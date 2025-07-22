@extends('layouts/contentNavbarLayout')

@section('title', 'Historique WhatsApp')

@section('content')
  <h4 class="py-3 mb-4">
    <span class="text-muted fw-light">Paramètres / WhatsApp /</span> Historique des messages
  </h4>

  <!-- Statistics Cards -->
  <div class="row mb-4">
    <div class="col-md-3">
    <div class="card">
      <div class="card-body">
      <div class="d-flex justify-content-between">
        <div>
        <span class="fw-medium d-block mb-1">Total des messages</span>
        <h3 class="card-title mb-0">{{ number_format($stats['total']) }}</h3>
        </div>
        <div class="avatar">
        <span class="avatar-initial rounded bg-label-primary">
          <i class="mdi mdi-message-text"></i>
        </span>
        </div>
      </div>
      </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="card">
      <div class="card-body">
      <div class="d-flex justify-content-between">
        <div>
        <span class="fw-medium d-block mb-1">Messages envoyés</span>
        <h3 class="card-title text-success mb-0">{{ number_format($stats['sent']) }}</h3>
        </div>
        <div class="avatar">
        <span class="avatar-initial rounded bg-label-success">
          <i class="mdi mdi-check-circle"></i>
        </span>
        </div>
      </div>
      </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="card">
      <div class="card-body">
      <div class="d-flex justify-content-between">
        <div>
        <span class="fw-medium d-block mb-1">Messages échoués</span>
        <h3 class="card-title text-danger mb-0">{{ number_format($stats['failed']) }}</h3>
        </div>
        <div class="avatar">
        <span class="avatar-initial rounded bg-label-danger">
          <i class="mdi mdi-close-circle"></i>
        </span>
        </div>
      </div>
      </div>
    </div>
    </div>
    <div class="col-md-3">
    <div class="card">
      <div class="card-body">
      <div class="d-flex justify-content-between">
        <div>
        <span class="fw-medium d-block mb-1">Aujourd'hui</span>
        <h3 class="card-title mb-0">{{ number_format($stats['today']) }}</h3>
        </div>
        <div class="avatar">
        <span class="avatar-initial rounded bg-label-info">
          <i class="mdi mdi-calendar-today"></i>
        </span>
        </div>
      </div>
      </div>
    </div>
    </div>
  </div>

  <div class="row">
    <!-- Send Test Message -->
    <div class="col-md-4">
    <div class="card mb-4">
      <h5 class="card-header">Envoyer un message test</h5>
      <div class="card-body">
      <form id="testMessageForm">
        @csrf
        <div class="mb-3">
        <label for="test_phone" class="form-label">Numéro de téléphone</label>
        <input type="text" class="form-control" id="test_phone" name="phone" placeholder="+221 77 123 45 67"
          required>
        <small class="form-text text-muted">Format international avec code pays</small>
        </div>

        <div class="mb-3">
        <label for="test_type" class="form-label">Type de message</label>
        <select class="form-select" id="test_type" name="type" onchange="toggleMessageFields()">
          <option value="text">Message personnalisé</option>
          <option value="template">Template prédéfini</option>
        </select>
        </div>

        <div class="mb-3" id="templateField" style="display: none;">
        <label for="test_template" class="form-label">Template</label>
        <select class="form-select" id="test_template" name="template">
          <option value="">Sélectionner un template</option>
          @foreach(config('ultramsg.templates') as $key => $template)
        <option value="{{ $key }}">{{ ucfirst(str_replace('_', ' ', $key)) }}</option>
      @endforeach
        </select>
        </div>

        <div class="mb-3" id="messageField">
        <label for="test_message" class="form-label">Message</label>
        <textarea class="form-control" id="test_message" name="message" rows="4"
          placeholder="Tapez votre message ici..."></textarea>
        <small class="form-text text-muted">
          <span id="charCount">0</span>/1000 caractères
        </small>
        </div>

        <button type="submit" class="btn btn-primary w-100">
        <i class="mdi mdi-send me-2"></i>Envoyer le message test
        </button>
      </form>
      </div>
    </div>
    </div>

    <!-- Messages History -->
    <div class="col-md-8">
    <div class="card">
      <div class="card-header">
      <div class="d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Historique des messages</h5>
        <div class="d-flex gap-2">
        <a href="{{ route('settings.whatsapp') }}" class="btn btn-sm btn-outline-secondary">
          <i class="mdi mdi-cog me-1"></i>Configuration
        </a>
        </div>
      </div>
      </div>

      <div class="card-body">
      <!-- Filters -->
      <form method="GET" action="{{ route('settings.whatsapp.history') }}" class="mb-3">
        <div class="row g-2">
        <div class="col-md-6">
          <input type="text" name="search" class="form-control" placeholder="Rechercher..."
          value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
          <select name="status" class="form-select">
          <option value="">Tous les statuts</option>
          <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Envoyés</option>
          <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Échoués
          </option>
          <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente
          </option>
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>
        </div>
      </form>

      <!-- Messages Table -->
      <div class="table-responsive">
        <table class="table table-hover">
        <thead>
          <tr>
          <th>Date</th>
          <th>Destinataire</th>
          <th>Message</th>
          <th>Type</th>
          <th>Statut</th>
          <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($messages as $message)
        <tr>
        <td>
          <small>{{ $message->created_at->format('d/m/Y H:i') }}</small>
        </td>
        <td>
          <div>
          <strong>{{ $message->formatted_phone }}</strong>
          @if($message->citizen)
        <br>
        <small class="text-muted">
        {{ $message->citizen->first_name }} {{ $message->citizen->last_name }}
        </small>
        @endif
          </div>
        </td>
        <td>
          <div class="text-truncate" style="max-width: 300px;" title="{{ $message->message }}">
          {{ Str::limit($message->message, 50) }}
          </div>
          @if($message->template)
        <small class="text-muted">
        Template: {{ $message->template }}
        </small>
        @endif
        </td>
        <td>
          <span class="badge bg-label-secondary">
          {{ ucfirst($message->type) }}
          </span>
        </td>
        <td>
          <span class="badge {{ $message->status_badge_class }}">
          {{ $message->status_label }}
          </span>
          @if($message->error)
        <i class="mdi mdi-alert-circle text-danger" data-bs-toggle="tooltip"
        title="{{ $message->error }}"></i>
        @endif
        </td>
        <td>
          <div class="dropdown">
          <button type="button" class="btn btn-sm btn-icon btn-text-secondary" data-bs-toggle="dropdown">
          <i class="mdi mdi-dots-vertical"></i>
          </button>
          <div class="dropdown-menu">
          <a class="dropdown-item" href="javascript:void(0);" onclick="viewMessage({{ $message->id }})">
          <i class="mdi mdi-eye me-2"></i>Voir détails
          </a>
          @if($message->status === 'failed')
        <a class="dropdown-item" href="javascript:void(0);" onclick="resendMessage({{ $message->id }})">
        <i class="mdi mdi-refresh me-2"></i>Renvoyer
        </a>
        @endif
          <div class="dropdown-divider"></div>
          <a class="dropdown-item text-danger" href="javascript:void(0);"
          onclick="deleteMessage({{ $message->id }})">
          <i class="mdi mdi-delete me-2"></i>Supprimer
          </a>
          </div>
          </div>
        </td>
        </tr>
      @empty
        <tr>
        <td colspan="6" class="text-center py-4">
        <i class="mdi mdi-message-off-outline mdi-48px text-muted mb-2"></i>
        <p class="text-muted">Aucun message trouvé</p>
        </td>
        </tr>
      @endforelse
        </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-3">
        {{ $messages->withQueryString()->links() }}
      </div>
      </div>
    </div>
    </div>
  </div>

  <!-- Message Details Modal -->
  <div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
      <h5 class="modal-title" id="messageModalLabel">Détails du message</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="messageDetails">
      <!-- Message details will be loaded here -->
      </div>
    </div>
    </div>
  </div>

  @push('scripts')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    // Character counter
    document.getElementById('test_message').addEventListener('input', function () {
    document.getElementById('charCount').textContent = this.value.length;
    });

    // Toggle message fields
    function toggleMessageFields() {
    const type = document.getElementById('test_type').value;
    const templateField = document.getElementById('templateField');
    const messageField = document.getElementById('messageField');
    const messageTextarea = document.getElementById('test_message');
    const templateSelect = document.getElementById('test_template');

    if (type === 'template') {
      templateField.style.display = 'block';
      messageField.style.display = 'none';
      messageTextarea.removeAttribute('required');
      messageTextarea.value = ''; // Clear message when switching to template
      templateSelect.setAttribute('required', 'required');
    } else {
      templateField.style.display = 'none';
      messageField.style.display = 'block';
      messageTextarea.setAttribute('required', 'required');
      templateSelect.removeAttribute('required');
      templateSelect.value = ''; // Clear template when switching to text
    }
    }

    // Send test message
    document.getElementById('testMessageForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const type = formData.get('type');

    // Remove empty fields based on type
    if (type === 'template') {
      formData.delete('message');
    } else {
      formData.delete('template');
    }

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi en cours...';

    fetch('{{ route("settings.whatsapp.test.send") }}', {
      method: 'POST',
      body: formData,
      headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json',
      }
    })
      .then(response => {
      if (!response.ok) {
      return response.json().then(err => Promise.reject(err));
      }
      return response.json();
      })
      .then(data => {
      if (data.success) {
      Swal.fire({
      icon: 'success',
      title: 'Message envoyé!',
      text: data.message,
      confirmButtonColor: '#696cff'
      });
      this.reset();
      document.getElementById('charCount').textContent = '0';
      toggleMessageFields(); // Reset fields visibility
      setTimeout(() => location.reload(), 2000);
      } else {
      Swal.fire({
      icon: 'error',
      title: 'Erreur',
      text: data.message,
      confirmButtonColor: '#696cff'
      });
      }
      })
      .catch(error => {
      console.error('Error:', error);
      let errorMessage = 'Une erreur est survenue';

      if (error.errors) {
      // Handle validation errors
      const errors = Object.values(error.errors).flat();
      errorMessage = errors.join('<br>');
      } else if (error.message) {
      errorMessage = error.message;
      }

      Swal.fire({
      icon: 'error',
      title: 'Erreur',
      html: errorMessage,
      confirmButtonColor: '#696cff'
      });
      })
      .finally(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
      });
    });

    // View message details
    function viewMessage(id) {
    fetch(`/settings/whatsapp/messages/${id}`, {
      headers: {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
      }
    })
      .then(response => response.json())
      .then(data => {
      let html = `
      <div class="mb-3">
      <label class="form-label fw-medium">Destinataire</label>
      <p class="mb-0">${data.to_number}</p>
      </div>
      <div class="mb-3">
      <label class="form-label fw-medium">Message</label>
      <p class="mb-0">${data.message}</p>
      </div>
      <div class="mb-3">
      <label class="form-label fw-medium">Type</label>
      <p class="mb-0">${data.type}</p>
      </div>`;

      if (data.template) {
      html += `
      <div class="mb-3">
      <label class="form-label fw-medium">Template</label>
      <p class="mb-0">${data.template}</p>
      </div>`;
      }

      html += `
      <div class="mb-3">
      <label class="form-label fw-medium">Statut</label>
      <p class="mb-0">
      <span class="badge ${data.status === 'sent' ? 'bg-label-success' : (data.status === 'failed' ? 'bg-label-danger' : 'bg-label-warning')}">
      ${data.status_label}
      </span>
      </p>
      </div>`;

      if (data.error) {
      html += `
      <div class="mb-3">
      <label class="form-label fw-medium text-danger">Erreur</label>
      <p class="mb-0 text-danger">${data.error}</p>
      </div>`;
      }

      html += `
      <div class="mb-3">
      <label class="form-label fw-medium">Date d'envoi</label>
      <p class="mb-0">${data.created_at}</p>
      </div>`;

      if (data.citizen) {
      html += `
      <div class="mb-3">
      <label class="form-label fw-medium">Citoyen</label>
      <p class="mb-0">
      <a href="/citizens/${data.citizen.id}" class="text-primary">
      ${data.citizen.name}
      </a>
      <br>
      <small class="text-muted">${data.citizen.phone}</small>
      </p>
      </div>`;
      }

      if (data.consular_card) {
      html += `
      <div class="mb-3">
      <label class="form-label fw-medium">Carte consulaire</label>
      <p class="mb-0">
      <a href="/consular-cards/${data.consular_card.id}" class="text-primary">
      ${data.consular_card.number}
      </a>
      </p>
      </div>`;
      }

      if (data.user) {
      html += `
      <div class="mb-3">
      <label class="form-label fw-medium">Envoyé par</label>
      <p class="mb-0">${data.user.name}</p>
      </div>`;
      }

      if (data.response) {
      html += `
      <div class="mb-3">
      <label class="form-label fw-medium">Réponse API</label>
      <div class="card bg-light">
      <div class="card-body">`;

      if (typeof data.response === 'object') {
      if (data.response.id) {
        html += `<div class="mb-2"><strong>ID du message:</strong> ${data.response.id}</div>`;
      }
      if (data.response.sent !== undefined) {
        const sentStatus = data.response.sent === 'true' || data.response.sent === true;
        html += `
      <div class="mb-2">
      <strong>Statut d'envoi:</strong>
      <span class="badge ${sentStatus ? 'bg-success' : 'bg-danger'}">
      ${sentStatus ? 'Envoyé avec succès' : 'Échec de l\'envoi'}
      </span>
      </div>`;
      }
      if (data.response.message) {
        html += `<div class="mb-2"><strong>Message de retour:</strong> ${data.response.message}</div>`;
      }
      if (data.response.error) {
        html += `<div class="mb-2 text-danger"><strong>Erreur:</strong> ${data.response.error}</div>`;
      }
      } else {
      html += `<p class="mb-0">${data.response}</p>`;
      }

      html += `
      </div>
      </div>
      </div>`;
      }

      html += `
      <div class="text-end">
      <a href="/settings/whatsapp/messages/${id}" class="btn btn-primary btn-sm">
      <i class="mdi mdi-open-in-new me-1"></i>Voir la page complète
      </a>
      </div>`;

      document.getElementById('messageDetails').innerHTML = html;
      const modal = new bootstrap.Modal(document.getElementById('messageModal'));
      modal.show();
      })
      .catch(error => {
      Swal.fire({
      icon: 'error',
      title: 'Erreur',
      text: 'Impossible de charger les détails du message',
      confirmButtonColor: '#696cff'
      });
      });
    }

    // Resend message
    function resendMessage(id) {
    Swal.fire({
      title: 'Renvoyer le message?',
      text: 'Voulez-vous renvoyer ce message?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#696cff',
      cancelButtonColor: '#8592a3',
      confirmButtonText: 'Oui, renvoyer',
      cancelButtonText: 'Annuler'
    }).then((result) => {
      if (result.isConfirmed) {
      fetch(`/settings/whatsapp/messages/${id}/resend`, {
      method: 'POST',
      headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json',
      }
      })
      .then(response => response.json())
      .then(data => {
      if (data.success) {
        Swal.fire({
        icon: 'success',
        title: 'Message renvoyé!',
        text: data.message,
        confirmButtonColor: '#696cff'
        });
        setTimeout(() => location.reload(), 2000);
      } else {
        Swal.fire({
        icon: 'error',
        title: 'Erreur',
        text: data.message,
        confirmButtonColor: '#696cff'
        });
      }
      });
      }
    });
    }

    // Delete message
    function deleteMessage(id) {
    Swal.fire({
      title: 'Supprimer le message?',
      text: 'Cette action est irréversible!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ff4c51',
      cancelButtonColor: '#8592a3',
      confirmButtonText: 'Oui, supprimer',
      cancelButtonText: 'Annuler'
    }).then((result) => {
      if (result.isConfirmed) {
      fetch(`/settings/whatsapp/messages/${id}`, {
      method: 'DELETE',
      headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json',
      }
      })
      .then(response => response.json())
      .then(data => {
      if (data.success) {
        Swal.fire({
        icon: 'success',
        title: 'Supprimé!',
        text: data.message,
        confirmButtonColor: '#696cff'
        });
        setTimeout(() => location.reload(), 1500);
      } else {
        Swal.fire({
        icon: 'error',
        title: 'Erreur',
        text: data.message,
        confirmButtonColor: '#696cff'
        });
      }
      });
      }
    });
    }

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Initialize form fields on page load
    document.addEventListener('DOMContentLoaded', function () {
    toggleMessageFields();
    });
    </script>
  @endpush
@endsection
