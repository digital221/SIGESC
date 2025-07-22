<div class="table-responsive">
    <table class="datatables-notification-templates table border-top">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Canal</th>
                <th>Type</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($templates as $template)
                <tr>
                    <td>{{ $template->name }}</td>
                    <td>
                        <span class="badge bg-label-{{ $template->channel === 'email' ? 'primary' : ($template->channel === 'whatsapp' ? 'success' : 'info') }}">
                            {{ ucfirst($template->channel) }}
                        </span>
                    </td>
                    <td>{{ $template->type }}</td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox"
                                   data-id="{{ $template->id }}"
                                   {{ $template->enabled ? 'checked' : '' }}>
                        </div>
                    </td>
                    <td>
                        <div class="d-inline-block">
                            <button type="button" class="btn btn-sm btn-icon">
                                <i class="fa fa-edit"></i> FA Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-icon">
                                <i class="ti ti-edit"></i> Tabler Edit
                            </button>
                            Test Action
                            <button type="button"
                                    class="btn btn-sm btn-icon delete-record"
                                    data-id="{{ $template->id }}">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modale d'édition de template -->
<div class="modal fade" id="editTemplateModal" tabindex="-1" aria-labelledby="editTemplateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editTemplateModalLabel">Modifier le template</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="editTemplateModalBody">
        <!-- Le formulaire sera chargé ici en AJAX -->
        <div class="text-center my-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Chargement...</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
