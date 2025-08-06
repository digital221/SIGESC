@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Configuration Templates')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/editor.css')}}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/quill/katex.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/quill/quill.js')}}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
@endsection

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Paramètres', 'route' => 'settings.index'],
        ['label' => 'Templates Documents']
    ]" />

    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <div class="avatar-initial bg-label-warning rounded-circle">
                                    <i class="mdi mdi-file-document-outline mdi-24px"></i>
                                </div>
                            </div>
                            <div>
                                <h4 class="card-title mb-1">📄 Templates Documents SIGESC</h4>
                                <p class="text-muted mb-0">Gestion des modèles de documents et certificats</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary" id="createTemplateBtn">
                                <i class="mdi mdi-plus me-1"></i>
                                Nouveau template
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
                        <a class="nav-link" href="{{ route('settings.documents') }}">
                            <i class="bx bx-file me-1"></i>{{ __('Documents') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('settings.templates') }}">
                            <i class="bx bx-file-blank me-1"></i>{{ __('Templates') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('settings.notifications') }}">
                            <i class="bx bx-bell me-1"></i>{{ __('Notifications') }}
                        </a>
                    </li>
                </ul>

                <!-- Templates List -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Templates Disponibles</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="templatesTable">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Type</th>
                                        <th>Module</th>
                                        <th>Langue</th>
                                        <th>Statut</th>
                                        <th>Dernière modification</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($templates ?? [] as $template)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="mdi mdi-file-document-outline me-2"></i>
                                                {{ $template['name'] ?? 'Template sans nom' }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-label-{{ $template['type'] == 'certificate' ? 'success' : ($template['type'] == 'email' ? 'info' : 'primary') }}">
                                                {{ $template['type_label'] ?? ucfirst($template['type'] ?? 'Document') }}
                                            </span>
                                        </td>
                                        <td>{{ $template['module'] ?? 'Général' }}</td>
                                        <td>
                                            <span class="badge bg-label-secondary">
                                                {{ strtoupper($template['language'] ?? 'FR') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $template['active'] ? 'success' : 'secondary' }}">
                                                {{ $template['active'] ? 'Actif' : 'Inactif' }}
                                            </span>
                                        </td>
                                        <td>{{ $template['updated_at'] ?? 'N/A' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                    Actions
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#" onclick="editTemplate('{{ $template['id'] ?? '' }}')">
                                                        <i class="mdi mdi-pencil me-1"></i>Modifier
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="#" onclick="previewTemplate('{{ $template['id'] ?? '' }}')">
                                                        <i class="mdi mdi-eye me-1"></i>Aperçu
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="#" onclick="duplicateTemplate('{{ $template['id'] ?? '' }}')">
                                                        <i class="mdi mdi-content-copy me-1"></i>Dupliquer
                                                    </a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item" href="#" onclick="downloadTemplate('{{ $template['id'] ?? '' }}')">
                                                        <i class="mdi mdi-download me-1"></i>Télécharger
                                                    </a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteTemplate('{{ $template['id'] ?? '' }}')">
                                                        <i class="mdi mdi-delete me-1"></i>Supprimer
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Aucun template trouvé</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Template Categories -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="mdi mdi-certificate mdi-48px text-success mb-3"></i>
                                <h5>Certificats</h5>
                                <p class="text-muted">Templates pour certificats consulaires</p>
                                <button class="btn btn-outline-success" onclick="createTemplate('certificate')">
                                    Créer un certificat
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="mdi mdi-email mdi-48px text-info mb-3"></i>
                                <h5>Emails</h5>
                                <p class="text-muted">Templates pour notifications email</p>
                                <button class="btn btn-outline-info" onclick="createTemplate('email')">
                                    Créer un email
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="mdi mdi-file-pdf-box mdi-48px text-danger mb-3"></i>
                                <h5>Documents PDF</h5>
                                <p class="text-muted">Templates pour documents officiels</p>
                                <button class="btn btn-outline-danger" onclick="createTemplate('pdf')">
                                    Créer un PDF
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="mdi mdi-message-text mdi-48px text-warning mb-3"></i>
                                <h5>SMS/WhatsApp</h5>
                                <p class="text-muted">Templates pour messages</p>
                                <button class="btn btn-outline-warning" onclick="createTemplate('sms')">
                                    Créer un message
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create/Edit Template Modal -->
    <div class="modal fade" id="templateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="templateModalTitle">Nouveau Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="templateForm">
                        <input type="hidden" id="template_id" name="template_id">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="template_name" class="form-label">Nom du template</label>
                                <input type="text" class="form-control" id="template_name" name="template_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="template_type" class="form-label">Type</label>
                                <select class="form-select" id="template_type" name="template_type" required>
                                    <option value="">Sélectionner un type</option>
                                    <option value="certificate">Certificat</option>
                                    <option value="email">Email</option>
                                    <option value="pdf">Document PDF</option>
                                    <option value="sms">SMS/WhatsApp</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="template_module" class="form-label">Module</label>
                                <select class="form-select" id="template_module" name="template_module">
                                    <option value="general">Général</option>
                                    <option value="consular_cards">Cartes Consulaires</option>
                                    <option value="visas">Visas</option>
                                    <option value="civil_status">État Civil</option>
                                    <option value="legalization">Légalisation</option>
                                    <option value="certificates">Certificats</option>
                                    <option value="elections">Élections</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="template_language" class="form-label">Langue</label>
                                <select class="form-select" id="template_language" name="template_language">
                                    <option value="fr">Français</option>
                                    <option value="en">Anglais</option>
                                    <option value="ar">Arabe</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="template_description" class="form-label">Description</label>
                            <textarea class="form-control" id="template_description" name="template_description" rows="2"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="template_content" class="form-label">Contenu du template</label>
                            <div id="template_editor" style="height: 300px;"></div>
                            <textarea id="template_content" name="template_content" style="display: none;"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="template_active" name="template_active" checked>
                                    <label class="form-check-label" for="template_active">
                                        Template actif
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="template_default" name="template_default">
                                    <label class="form-check-label" for="template_default">
                                        Template par défaut
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <h6>Variables disponibles :</h6>
                            <p class="mb-0">
                                <code>{name}</code>, <code>{reference}</code>, <code>{date}</code>, <code>{status}</code>, 
                                <code>{consulate_name}</code>, <code>{consulate_address}</code>, <code>{user_name}</code>
                            </p>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="saveTemplate">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Aperçu du Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="preview_content"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" id="generatePreview">Générer PDF</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
<script>
let quillEditor;

$(document).ready(function() {
    // Initialize DataTable
    $('#templatesTable').DataTable({
        order: [[5, 'desc']],
        pageLength: 10,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
        }
    });

    // Initialize Quill editor
    quillEditor = new Quill('#template_editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'align': [] }],
                ['link', 'image'],
                ['clean']
            ]
        }
    });

    // Create template button
    $('#createTemplateBtn').click(function() {
        openTemplateModal();
    });

    // Save template
    $('#saveTemplate').click(function() {
        saveTemplate();
    });
});

function createTemplate(type) {
    openTemplateModal();
    if (type) {
        $('#template_type').val(type);
    }
}

function openTemplateModal(templateId = null) {
    $('#templateForm')[0].reset();
    $('#template_id').val(templateId || '');
    
    if (templateId) {
        $('#templateModalTitle').text('Modifier Template');
        loadTemplate(templateId);
    } else {
        $('#templateModalTitle').text('Nouveau Template');
        quillEditor.setContents([]);
    }
    
    $('#templateModal').modal('show');
}

function loadTemplate(id) {
    $.ajax({
        url: '{{ route("settings.templates.show", ":id") }}'.replace(':id', id),
        method: 'GET',
        success: function(response) {
            if (response.success) {
                var template = response.template;
                $('#template_name').val(template.name);
                $('#template_type').val(template.type);
                $('#template_module').val(template.module);
                $('#template_language').val(template.language);
                $('#template_description').val(template.description);
                $('#template_active').prop('checked', template.active);
                $('#template_default').prop('checked', template.is_default);
                
                quillEditor.root.innerHTML = template.content;
            }
        }
    });
}

function saveTemplate() {
    var formData = {
        _token: '{{ csrf_token() }}',
        id: $('#template_id').val(),
        name: $('#template_name').val(),
        type: $('#template_type').val(),
        module: $('#template_module').val(),
        language: $('#template_language').val(),
        description: $('#template_description').val(),
        content: quillEditor.root.innerHTML,
        active: $('#template_active').is(':checked') ? 1 : 0,
        is_default: $('#template_default').is(':checked') ? 1 : 0
    };

    var url = formData.id ? 
        '{{ route("settings.templates.update", ":id") }}'.replace(':id', formData.id) :
        '{{ route("settings.templates.store") }}';

    $.ajax({
        url: url,
        method: formData.id ? 'PUT' : 'POST',
        data: formData,
        success: function(response) {
            if (response.success) {
                alert('Template enregistré avec succès !');
                $('#templateModal').modal('hide');
                location.reload();
            } else {
                alert('Erreur : ' + response.message);
            }
        },
        error: function() {
            alert('Erreur lors de l\'enregistrement du template');
        }
    });
}

function editTemplate(id) {
    openTemplateModal(id);
}

function previewTemplate(id) {
    $.ajax({
        url: '{{ route("settings.templates.preview", ":id") }}'.replace(':id', id),
        method: 'GET',
        success: function(response) {
            if (response.success) {
                $('#preview_content').html(response.preview);
                $('#previewModal').modal('show');
            }
        }
    });
}

function duplicateTemplate(id) {
    $.ajax({
        url: '{{ route("settings.templates.duplicate", ":id") }}'.replace(':id', id),
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                alert('Template dupliqué avec succès !');
                location.reload();
            } else {
                alert('Erreur : ' + response.message);
            }
        }
    });
}

function downloadTemplate(id) {
    window.location.href = '{{ route("settings.templates.download", ":id") }}'.replace(':id', id);
}

function deleteTemplate(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce template ?')) {
        $.ajax({
            url: '{{ route("settings.templates.destroy", ":id") }}'.replace(':id', id),
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    alert('Template supprimé avec succès !');
                    location.reload();
                } else {
                    alert('Erreur : ' + response.message);
                }
            }
        });
    }
}
</script>
@endsection
