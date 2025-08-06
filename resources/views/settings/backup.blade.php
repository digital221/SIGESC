@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration Sauvegarde')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
@endsection

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Paramètres', 'route' => 'settings.index'],
        ['label' => 'Configuration Sauvegarde']
    ]" />

    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-success rounded-circle">
                                    <i class="mdi mdi-cloud-upload-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">💾 Configuration Sauvegarde SIGESC</h4>
                                <p class="text-muted mb-0">Paramètres de sauvegarde automatique et restauration</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-success" id="createBackupBtn">
                                <i class="mdi mdi-backup-restore me-1"></i>
                                Créer sauvegarde
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="nav-align-top mb-4">
                <ul class="nav nav-pills mb-3" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('settings.index') }}">
                            <i class="bx bx-cog me-1"></i>{{ __('Général') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('settings.security') }}">
                            <i class="bx bx-shield me-1"></i>{{ __('Sécurité') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('settings.backup') }}">
                            <i class="bx bx-cloud-upload me-1"></i>{{ __('Sauvegarde') }}
                        </a>
                    </li>
                </ul>

                <!-- Backup Configuration Form -->
                <form id="backupForm" method="POST" action="{{ route('settings.backup.update') }}">
                    @csrf
                    
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Configuration Automatique</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="auto_backup_enabled" name="auto_backup_enabled" 
                                               {{ (old('auto_backup_enabled', $settings['auto_backup_enabled'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="auto_backup_enabled">
                                            Sauvegarde automatique activée
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="backup_frequency" class="form-label">Fréquence de sauvegarde</label>
                                    <select class="form-select" id="backup_frequency" name="backup_frequency">
                                        <option value="daily" {{ (old('backup_frequency', $settings['backup_frequency'] ?? 'daily') == 'daily') ? 'selected' : '' }}>Quotidienne</option>
                                        <option value="weekly" {{ (old('backup_frequency', $settings['backup_frequency'] ?? '') == 'weekly') ? 'selected' : '' }}>Hebdomadaire</option>
                                        <option value="monthly" {{ (old('backup_frequency', $settings['backup_frequency'] ?? '') == 'monthly') ? 'selected' : '' }}>Mensuelle</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="backup_time" class="form-label">Heure de sauvegarde</label>
                                    <input type="time" class="form-control" id="backup_time" name="backup_time" 
                                           value="{{ old('backup_time', $settings['backup_time'] ?? '02:00') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="backup_retention_days" class="form-label">Rétention (jours)</label>
                                    <input type="number" class="form-control" id="backup_retention_days" name="backup_retention_days" 
                                           value="{{ old('backup_retention_days', $settings['backup_retention_days'] ?? '30') }}" 
                                           min="7" max="365">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Contenu de la Sauvegarde</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="backup_database" name="backup_database" 
                                               {{ (old('backup_database', $settings['backup_database'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="backup_database">
                                            Base de données
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="backup_files" name="backup_files" 
                                               {{ (old('backup_files', $settings['backup_files'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="backup_files">
                                            Fichiers uploadés
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="backup_config" name="backup_config" 
                                               {{ (old('backup_config', $settings['backup_config'] ?? '1') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="backup_config">
                                            Configuration système
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Stockage Cloud</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="cloud_provider" class="form-label">Fournisseur cloud</label>
                                    <select class="form-select" id="cloud_provider" name="cloud_provider">
                                        <option value="local" {{ (old('cloud_provider', $settings['cloud_provider'] ?? 'local') == 'local') ? 'selected' : '' }}>Stockage local uniquement</option>
                                        <option value="aws" {{ (old('cloud_provider', $settings['cloud_provider'] ?? '') == 'aws') ? 'selected' : '' }}>Amazon S3</option>
                                        <option value="google" {{ (old('cloud_provider', $settings['cloud_provider'] ?? '') == 'google') ? 'selected' : '' }}>Google Cloud Storage</option>
                                        <option value="dropbox" {{ (old('cloud_provider', $settings['cloud_provider'] ?? '') == 'dropbox') ? 'selected' : '' }}>Dropbox</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="cloud_backup_enabled" name="cloud_backup_enabled" 
                                               {{ (old('cloud_backup_enabled', $settings['cloud_backup_enabled'] ?? '0') == '1') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="cloud_backup_enabled">
                                            Sauvegarde cloud activée
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div id="cloudCredentials" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="cloud_access_key" class="form-label">Clé d'accès</label>
                                        <input type="password" class="form-control" id="cloud_access_key" name="cloud_access_key" 
                                               value="{{ old('cloud_access_key', $settings['cloud_access_key'] ?? '') }}" 
                                               placeholder="••••••••••••">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="cloud_secret_key" class="form-label">Clé secrète</label>
                                        <input type="password" class="form-control" id="cloud_secret_key" name="cloud_secret_key" 
                                               value="{{ old('cloud_secret_key', $settings['cloud_secret_key'] ?? '') }}" 
                                               placeholder="••••••••••••">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="cloud_bucket" class="form-label">Bucket/Conteneur</label>
                                        <input type="text" class="form-control" id="cloud_bucket" name="cloud_bucket" 
                                               value="{{ old('cloud_bucket', $settings['cloud_bucket'] ?? '') }}" 
                                               placeholder="sigesc-backups">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="cloud_region" class="form-label">Région</label>
                                        <input type="text" class="form-control" id="cloud_region" name="cloud_region" 
                                               value="{{ old('cloud_region', $settings['cloud_region'] ?? '') }}" 
                                               placeholder="eu-west-1">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="mdi mdi-content-save me-1"></i>
                            Enregistrer la configuration
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                            <i class="mdi mdi-refresh me-1"></i>
                            Annuler
                        </button>
                        <button type="button" class="btn btn-outline-warning" id="testBackupBtn">
                            <i class="mdi mdi-test-tube me-1"></i>
                            Tester la configuration
                        </button>
                    </div>
                </form>
            </div>

            <!-- Backup History -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Historique des Sauvegardes</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="backupHistoryTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Taille</th>
                                    <th>Statut</th>
                                    <th>Stockage</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($backups ?? [] as $backup)
                                <tr>
                                    <td>{{ $backup['date'] ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $backup['type'] == 'auto' ? 'primary' : 'info' }}">
                                            {{ $backup['type'] == 'auto' ? 'Automatique' : 'Manuelle' }}
                                        </span>
                                    </td>
                                    <td>{{ $backup['size'] ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $backup['status'] == 'success' ? 'success' : 'danger' }}">
                                            {{ $backup['status'] == 'success' ? 'Réussie' : 'Échouée' }}
                                        </span>
                                    </td>
                                    <td>{{ $backup['storage'] ?? 'Local' }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                Actions
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="downloadBackup('{{ $backup['id'] ?? '' }}')">
                                                    <i class="mdi mdi-download me-1"></i>Télécharger
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="restoreBackup('{{ $backup['id'] ?? '' }}')">
                                                    <i class="mdi mdi-restore me-1"></i>Restaurer
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteBackup('{{ $backup['id'] ?? '' }}')">
                                                    <i class="mdi mdi-delete me-1"></i>Supprimer
                                                </a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Aucune sauvegarde trouvée</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Backup Modal -->
    <div class="modal fade" id="createBackupModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Créer une sauvegarde manuelle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createBackupForm">
                        <div class="mb-3">
                            <label for="backup_name" class="form-label">Nom de la sauvegarde</label>
                            <input type="text" class="form-control" id="backup_name" name="backup_name" 
                                   placeholder="Sauvegarde manuelle {{ date('Y-m-d') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contenu à sauvegarder</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="manual_backup_database" name="content[]" value="database" checked>
                                <label class="form-check-label" for="manual_backup_database">Base de données</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="manual_backup_files" name="content[]" value="files" checked>
                                <label class="form-check-label" for="manual_backup_files">Fichiers uploadés</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="manual_backup_config" name="content[]" value="config">
                                <label class="form-check-label" for="manual_backup_config">Configuration système</label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-success" id="startBackup">Créer la sauvegarde</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#backupHistoryTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
        }
    });

    // Toggle cloud credentials visibility
    function toggleCloudCredentials() {
        var provider = $('#cloud_provider').val();
        var enabled = $('#cloud_backup_enabled').is(':checked');
        
        if (provider !== 'local' && enabled) {
            $('#cloudCredentials').show();
        } else {
            $('#cloudCredentials').hide();
        }
    }

    $('#cloud_provider, #cloud_backup_enabled').change(toggleCloudCredentials);
    toggleCloudCredentials();

    // Create backup button
    $('#createBackupBtn').click(function() {
        $('#createBackupModal').modal('show');
    });

    // Start backup
    $('#startBackup').click(function() {
        var name = $('#backup_name').val() || 'Sauvegarde manuelle ' + new Date().toISOString().split('T')[0];
        var content = [];
        $('input[name="content[]"]:checked').each(function() {
            content.push($(this).val());
        });

        if (content.length === 0) {
            alert('Veuillez sélectionner au moins un élément à sauvegarder');
            return;
        }

        $.ajax({
            url: '{{ route("settings.backup.create") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: name,
                content: content
            },
            success: function(response) {
                if (response.success) {
                    alert('Sauvegarde créée avec succès !');
                    $('#createBackupModal').modal('hide');
                    location.reload();
                } else {
                    alert('Erreur : ' + response.message);
                }
            },
            error: function() {
                alert('Erreur lors de la création de la sauvegarde');
            }
        });
    });

    // Test backup configuration
    $('#testBackupBtn').click(function() {
        $.ajax({
            url: '{{ route("settings.backup.test") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    alert('Configuration de sauvegarde testée avec succès !');
                } else {
                    alert('Erreur de configuration : ' + response.message);
                }
            },
            error: function() {
                alert('Erreur lors du test de la configuration');
            }
        });
    });
});

// Backup actions
function downloadBackup(id) {
    window.location.href = '{{ route("settings.backup.download", ":id") }}'.replace(':id', id);
}

function restoreBackup(id) {
    if (confirm('Êtes-vous sûr de vouloir restaurer cette sauvegarde ? Cette action remplacera les données actuelles.')) {
        $.ajax({
            url: '{{ route("settings.backup.restore", ":id") }}'.replace(':id', id),
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    alert('Sauvegarde restaurée avec succès !');
                    location.reload();
                } else {
                    alert('Erreur : ' + response.message);
                }
            },
            error: function() {
                alert('Erreur lors de la restauration');
            }
        });
    }
}

function deleteBackup(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette sauvegarde ?')) {
        $.ajax({
            url: '{{ route("settings.backup.delete", ":id") }}'.replace(':id', id),
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    alert('Sauvegarde supprimée avec succès !');
                    location.reload();
                } else {
                    alert('Erreur : ' + response.message);
                }
            },
            error: function() {
                alert('Erreur lors de la suppression');
            }
        });
    }
}
</script>
@endsection
