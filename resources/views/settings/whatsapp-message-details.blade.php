@extends('layouts/contentNavbarLayout')

@section('title', 'Détails du message WhatsApp')

@section('content')
  <h4 class="py-3 mb-4">
    <span class="text-muted fw-light">Paramètres /</span>
    <span class="text-muted fw-light">WhatsApp /</span>
    <span class="text-muted fw-light">Historique /</span> Détails du message
  </h4>

  <div class="card">
    <div class="card-header">
    <div class="d-flex justify-content-between align-items-center">
      <h5 class="card-title mb-0">Détails du message</h5>
      <div>
      <a href="{{ route('settings.whatsapp.history') }}" class="btn btn-sm btn-outline-secondary me-2">
        <i class="mdi mdi-arrow-left me-1"></i>Retour à l'historique
      </a>
      <a href="{{ route('settings.whatsapp') }}" class="btn btn-sm btn-outline-primary">
        <i class="mdi mdi-cog me-1"></i>Configuration WhatsApp
      </a>
      </div>
    </div>
    </div>
    <div class="card-body">
    <div class="mb-3">
      <label class="form-label fw-medium">Destinataire</label>
      <p class="mb-0">{{ $details['to_number'] }}</p>
    </div>
    <div class="mb-3">
      <label class="form-label fw-medium">Message</label>
      <p class="mb-0">{{ $details['message'] }}</p>
    </div>
    <div class="mb-3">
      <label class="form-label fw-medium">Type</label>
      <p class="mb-0">{{ $details['type'] }}</p>
    </div>
    @if($details['template'])
    <div class="mb-3">
      <label class="form-label fw-medium">Template</label>
      <p class="mb-0">{{ $details['template'] }}</p>
    </div>
    @endif
    <div class="mb-3">
      <label class="form-label fw-medium">Statut</label>
      <p class="mb-0">
      <span
        class="badge {{ $details['status'] === 'sent' ? 'bg-label-success' : ($details['status'] === 'failed' ? 'bg-label-danger' : 'bg-label-warning') }}">
        {{ $details['status_label'] }}
      </span>
      </p>
    </div>
    @if($details['error'])
    <div class="mb-3">
      <label class="form-label fw-medium text-danger">Erreur</label>
      <p class="mb-0 text-danger">{{ $details['error'] }}</p>
    </div>
    @endif
    <div class="mb-3">
      <label class="form-label fw-medium">Date d'envoi</label>
      <p class="mb-0">{{ $details['created_at'] }}</p>
    </div>
    @if($details['citizen'])
    <div class="mb-3">
      <label class="form-label fw-medium">Citoyen</label>
      <p class="mb-0">
      <a href="/citizens/{{ $details['citizen']['id'] }}" class="text-primary">
      {{ $details['citizen']['name'] }}
      </a>
      <br>
      <small class="text-muted">{{ $details['citizen']['phone'] }}</small>
      </p>
    </div>
    @endif
    @if($details['consular_card'])
    <div class="mb-3">
      <label class="form-label fw-medium">Carte consulaire</label>
      <p class="mb-0">
      <a href="/consular-cards/{{ $details['consular_card']['id'] }}" class="text-primary">
      {{ $details['consular_card']['number'] }}
      </a>
      </p>
    </div>
    @endif
    @if($details['user'])
    <div class="mb-3">
      <label class="form-label fw-medium">Envoyé par</label>
      <p class="mb-0">{{ $details['user']['name'] }}</p>
    </div>
    @endif
    @if($details['response'])
    <div class="mb-3">
      <label class="form-label fw-medium">Réponse API</label>
      <div class="card bg-light">
      <div class="card-body">
      @if(is_array($details['response']) || is_object($details['response']))
      @php
      $response = is_array($details['response']) ? $details['response'] : json_decode(json_encode($details['response']), true);
      @endphp

      @if(isset($response['id']))
      <div class="mb-2">
      <strong>ID du message:</strong> {{ $response['id'] }}
      </div>
      @endif

      @if(isset($response['sent']))
      <div class="mb-2">
      <strong>Statut d'envoi:</strong>
      @if($response['sent'] === 'true' || $response['sent'] === true)
      <span class="badge bg-success">Envoyé avec succès</span>
      @else
      <span class="badge bg-danger">Échec de l'envoi</span>
      @endif
      </div>
      @endif

      @if(isset($response['message']))
      <div class="mb-2">
      <strong>Message de retour:</strong> {{ $response['message'] }}
      </div>
      @endif

      @if(isset($response['error']))
      <div class="mb-2 text-danger">
      <strong>Erreur:</strong> {{ $response['error'] }}
      </div>
      @endif

      @foreach($response as $key => $value)
      @if(!in_array($key, ['id', 'sent', 'message', 'error']))
      <div class="mb-2">
      <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong>
      @if(is_array($value) || is_object($value))
      {{ json_encode($value) }}
      @else
      {{ $value }}
      @endif
      </div>
      @endif
      @endforeach
      @else
      <p class="mb-0">{{ $details['response'] }}</p>
      @endif
      </div>
      </div>
    </div>
    @endif
    </div>

    <div class="card-footer">
    <div class="d-flex justify-content-between">
      <a href="{{ route('settings.whatsapp.history') }}" class="btn btn-secondary">
      <i class="mdi mdi-arrow-left me-1"></i>Retour à l'historique
      </a>
      <div>
      @if($details['status'] === 'failed')
      <button type="button" class="btn btn-warning me-2" onclick="resendMessage({{ $details['id'] }})">
      <i class="mdi mdi-refresh me-1"></i>Renvoyer le message
      </button>
    @endif
      <button type="button" class="btn btn-danger" onclick="deleteMessage({{ $details['id'] }})">
        <i class="mdi mdi-delete me-1"></i>Supprimer
      </button>
      </div>
    </div>
    </div>
  </div>

  @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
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
        setTimeout(() => {
        window.location.href = '{{ route("settings.whatsapp.history") }}';
        }, 1500);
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
    </script>
  @endpush
@endsection
