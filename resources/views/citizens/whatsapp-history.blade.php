@extends('layouts.app')

@section('title', 'Historique WhatsApp - ' . $citizen->full_name)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Historique WhatsApp</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('citizens.index') }}">Citoyens</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('citizens.show', $citizen) }}">{{ $citizen->full_name }}</a></li>
                        <li class="breadcrumb-item active">Historique WhatsApp</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Citizen Info Card -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="avatar-md">
                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary font-size-16">
                                    <i class="mdi mdi-account"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="font-size-16 mb-1">{{ $citizen->full_name }}</h5>
                            <p class="text-muted mb-0">
                                <i class="mdi mdi-phone me-1"></i>
                                {{ $citizen->phone ?: 'Aucun numéro de téléphone' }}
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="{{ route('citizens.show', $citizen) }}" class="btn btn-outline-primary btn-sm">
                                <i class="mdi mdi-arrow-left me-1"></i>Retour au profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-4">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Total messages</p>
                            <h4 class="mb-0">{{ $stats['total'] }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                <span class="avatar-title">
                                    <i class="mdi mdi-message-text font-size-16"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Messages envoyés</p>
                            <h4 class="mb-0 text-success">{{ $stats['sent'] }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-success">
                                <span class="avatar-title">
                                    <i class="mdi mdi-check-circle font-size-16"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Messages échoués</p>
                            <h4 class="mb-0 text-danger">{{ $stats['failed'] }}</h4>
                        </div>
                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-danger">
                                <span class="avatar-title">
                                    <i class="mdi mdi-close-circle font-size-16"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages History -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title mb-0 flex-grow-1">
                            <i class="mdi mdi-message-text-outline me-2"></i>
                            Historique des messages
                        </h4>
                        @if($citizen->phone)
                        <div class="flex-shrink-0">
                            <button type="button" class="btn btn-primary btn-sm" onclick="refreshHistory()">
                                <i class="mdi mdi-refresh me-1"></i>Actualiser
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($messages->count() > 0)
                        <div class="timeline">
                            @foreach($messages as $message)
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    @if($message->status === 'sent')
                                        <div class="timeline-marker-icon bg-success">
                                            <i class="mdi mdi-check"></i>
                                        </div>
                                    @elseif($message->status === 'failed')
                                        <div class="timeline-marker-icon bg-danger">
                                            <i class="mdi mdi-close"></i>
                                        </div>
                                    @else
                                        <div class="timeline-marker-icon bg-warning">
                                            <i class="mdi mdi-clock-outline"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                @if($message->template)
                                                    <span class="badge bg-info me-2">{{ ucfirst(str_replace('_', ' ', $message->template)) }}</span>
                                                @endif
                                                @if($message->status === 'sent')
                                                    <span class="text-success">Message envoyé</span>
                                                @elseif($message->status === 'failed')
                                                    <span class="text-danger">Échec d'envoi</span>
                                                @else
                                                    <span class="text-warning">En attente</span>
                                                @endif
                                            </h6>
                                            <p class="text-muted mb-0">
                                                <i class="mdi mdi-clock-outline me-1"></i>
                                                {{ $message->created_at->format('d/m/Y à H:i') }}
                                                <span class="ms-2">
                                                    <i class="mdi mdi-phone me-1"></i>
                                                    {{ $message->phone_number }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="message-content">
                                        <div class="bg-light p-3 rounded">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $message->message }}</p>
                                        </div>
                                        @if($message->error_message)
                                        <div class="alert alert-danger mt-2 mb-0">
                                            <small><strong>Erreur :</strong> {{ $message->error_message }}</small>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $messages->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="avatar-md mx-auto mb-4">
                                <div class="avatar-title bg-light rounded-circle">
                                    <i class="mdi mdi-message-outline font-size-24 text-muted"></i>
                                </div>
                            </div>
                            <h5 class="text-muted">Aucun message WhatsApp</h5>
                            <p class="text-muted">Aucun message WhatsApp n'a été envoyé à ce citoyen.</p>
                            @if($citizen->phone)
                            <a href="{{ route('citizens.show', $citizen) }}" class="btn btn-primary">
                                <i class="mdi mdi-message-plus me-1"></i>Envoyer un message
                            </a>
                            @else
                            <p class="text-warning">
                                <i class="mdi mdi-alert-circle me-1"></i>
                                Aucun numéro de téléphone renseigné pour ce citoyen.
                            </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline:before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
}

.timeline-marker-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
}

.timeline-content {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    border-left: 4px solid #007bff;
}

.message-content {
    margin-top: 15px;
}
</style>
@endpush

@push('scripts')
<script>
function refreshHistory() {
    location.reload();
}
</script>
@endpush
@endsection
