@extends('layouts/contentNavbarLayout')

@section('title', 'SIGESC - Notifications')

@section('vendor-style')
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
@endsection

@section('content')
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1">🔔 Centre de Notifications SIGESC</h4>
                            <p class="text-muted mb-0">Gérez toutes vos notifications et alertes système</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary" onclick="markAllAsRead()">
                                <i class="mdi mdi-check-all me-1"></i>Tout marquer comme lu
                            </button>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#createNotificationModal">
                                <i class="mdi mdi-plus me-1"></i>Nouvelle notification
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-primary rounded-circle">
                                <i class="mdi mdi-bell mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ \App\Models\Notification::count() }}</h5>
                            <small>Total notifications</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-warning rounded-circle">
                                <i class="mdi mdi-bell-ring mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ \App\Models\Notification::whereNull('read_at')->count() }}</h5>
                            <small>Non lues</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-success rounded-circle">
                                <i class="mdi mdi-check-circle mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ \App\Models\Notification::whereNotNull('read_at')->count() }}</h5>
                            <small>Lues</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <div class="avatar-initial bg-label-info rounded-circle">
                                <i class="mdi mdi-clock-outline mdi-24px"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">
                                {{ \App\Models\Notification::where('created_at', '>=', now()->subDay())->count() }}</h5>
                            <small>Aujourd'hui</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Notifications List -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Notifications récentes</h5>
                    <div class="d-flex gap-2">
                        <div class="btn-group btn-group-sm" role="group">
                            <input type="radio" class="btn-check" name="filter" id="all" value="all" checked>
                            <label class="btn btn-outline-primary" for="all">Toutes</label>

                            <input type="radio" class="btn-check" name="filter" id="unread" value="unread">
                            <label class="btn btn-outline-warning" for="unread">Non lues</label>

                            <input type="radio" class="btn-check" name="filter" id="read" value="read">
                            <label class="btn btn-outline-success" for="read">Lues</label>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="notifications-container" style="max-height: 600px; overflow-y: auto;">
                        @forelse(\App\Models\Notification::with('notifiable')->latest()->limit(20)->get() as $notification)
                            <div class="notification-item d-flex align-items-start p-3 border-bottom {{ $notification->read_at ? '' : 'bg-light' }}"
                                data-notification-id="{{ $notification->id }}"
                                data-read="{{ $notification->read_at ? 'true' : 'false' }}">
                                <div class="avatar me-3">
                                    @php
                                        $iconConfig = [
                                            'card_approved' => ['icon' => 'check-circle', 'color' => 'success'],
                                            'card_rejected' => ['icon' => 'close-circle', 'color' => 'danger'],
                                            'card_delivered' => ['icon' => 'truck-delivery', 'color' => 'info'],
                                            'citizen_registered' => ['icon' => 'account-plus', 'color' => 'primary'],
                                            'system_alert' => ['icon' => 'alert', 'color' => 'warning'],
                                            'default' => ['icon' => 'bell', 'color' => 'secondary']
                                        ];
                                        $config = $iconConfig[$notification->type] ?? $iconConfig['default'];
                                    @endphp
                                    <div class="avatar-initial bg-label-{{ $config['color'] }} rounded-circle">
                                        <i class="mdi mdi-{{ $config['icon'] }} mdi-20px"></i>
                                    </div>
                                </div>

                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <h6 class="mb-0">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                                        <div class="d-flex align-items-center gap-2">
                                            @if(!$notification->read_at)
                                                <span class="badge bg-primary rounded-pill"
                                                    style="width: 8px; height: 8px; padding: 0;"></span>
                                            @endif
                                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>

                                    <p class="text-muted mb-2">{{ $notification->data['message'] ?? 'Aucun message' }}</p>

                                    @if(isset($notification->data['action_url']))
                                        <a href="{{ $notification->data['action_url'] }}" class="btn btn-sm btn-outline-primary">
                                            Voir détails
                                        </a>
                                    @endif
                                </div>

                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="mdi mdi-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        @if(!$notification->read_at)
                                            <a class="dropdown-item" href="javascript:void(0);"
                                                onclick="markAsRead('{{ $notification->id }}')">
                                                <i class="mdi mdi-check me-2"></i>Marquer comme lu
                                            </a>
                                        @else
                                            <a class="dropdown-item" href="javascript:void(0);"
                                                onclick="markAsUnread('{{ $notification->id }}')">
                                                <i class="mdi mdi-bell me-2"></i>Marquer comme non lu
                                            </a>
                                        @endif
                                        <a class="dropdown-item text-danger" href="javascript:void(0);"
                                            onclick="deleteNotification('{{ $notification->id }}')">
                                            <i class="mdi mdi-trash-can-outline me-2"></i>Supprimer
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center p-4">
                                <div class="avatar avatar-xl mx-auto mb-3">
                                    <div class="avatar-initial bg-label-secondary rounded-circle">
                                        <i class="mdi mdi-bell-off mdi-36px"></i>
                                    </div>
                                </div>
                                <h6>Aucune notification</h6>
                                <p class="text-muted">Vous n'avez aucune notification pour le moment.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if(\App\Models\Notification::count() > 20)
                    <div class="card-footer text-center">
                        <button type="button" class="btn btn-outline-primary" onclick="loadMoreNotifications()">
                            <i class="mdi mdi-reload me-1"></i>Charger plus
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-xl-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Actions rapides</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#createNotificationModal">
                            <i class="mdi mdi-plus me-2"></i>Créer une notification
                        </button>
                        <button type="button" class="btn btn-outline-success" onclick="markAllAsRead()">
                            <i class="mdi mdi-check-all me-2"></i>Tout marquer comme lu
                        </button>
                        <button type="button" class="btn btn-outline-warning" onclick="exportNotifications()">
                            <i class="mdi mdi-download me-2"></i>Exporter les notifications
                        </button>
                        <button type="button" class="btn btn-outline-danger" onclick="clearAllNotifications()">
                            <i class="mdi mdi-delete-sweep me-2"></i>Supprimer toutes les lues
                        </button>
                    </div>
                </div>
            </div>

            <!-- Notification Types -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Types de notifications</h5>
                </div>
                <div class="card-body">
                    @php
                        $notificationTypes = [
                            'card_approved' => ['label' => 'Cartes approuvées', 'icon' => 'check-circle', 'color' => 'success'],
                            'card_rejected' => ['label' => 'Cartes rejetées', 'icon' => 'close-circle', 'color' => 'danger'],
                            'card_delivered' => ['label' => 'Cartes livrées', 'icon' => 'truck-delivery', 'color' => 'info'],
                            'citizen_registered' => ['label' => 'Nouveaux citoyens', 'icon' => 'account-plus', 'color' => 'primary'],
                            'system_alert' => ['label' => 'Alertes système', 'icon' => 'alert', 'color' => 'warning']
                        ];
                    @endphp

                    @foreach($notificationTypes as $type => $config)
                        @php
                            $count = \App\Models\Notification::where('type', $type)->count();
                          @endphp
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm me-3">
                                    <div class="avatar-initial bg-label-{{ $config['color'] }} rounded-circle">
                                        <i class="mdi mdi-{{ $config['icon'] }} mdi-16px"></i>
                                    </div>
                                </div>
                                <span>{{ $config['label'] }}</span>
                            </div>
                            <span class="badge bg-label-{{ $config['color'] }}">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Settings -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Paramètres de notification</h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                        <label class="form-check-label" for="emailNotifications">
                            Notifications par email
                        </label>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="pushNotifications" checked>
                        <label class="form-check-label" for="pushNotifications">
                            Notifications push
                        </label>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="soundNotifications">
                        <label class="form-check-label" for="soundNotifications">
                            Sons de notification
                        </label>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="autoMarkRead">
                        <label class="form-check-label" for="autoMarkRead">
                            Marquer automatiquement comme lu
                        </label>
                    </div>

                    <div class="mt-3">
                        <button type="button" class="btn btn-primary btn-sm" onclick="saveNotificationSettings()">
                            <i class="mdi mdi-check me-1"></i>Sauvegarder
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Notification Modal -->
    <div class="modal fade" id="createNotificationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="mdi mdi-bell-plus me-2"></i>Créer une notification
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="createNotificationForm" method="POST" action="{{ route('notifications.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <input type="text" id="title" name="title" class="form-control"
                                        placeholder="Titre de la notification" required>
                                    <label for="title">Titre *</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="type" name="type" class="form-select" required>
                                        <option value="">Sélectionner le type</option>
                                        <option value="info">Information</option>
                                        <option value="success">Succès</option>
                                        <option value="warning">Avertissement</option>
                                        <option value="error">Erreur</option>
                                        <option value="system">Système</option>
                                    </select>
                                    <label for="type">Type *</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <select id="priority" name="priority" class="form-select" required>
                                        <option value="low">Faible</option>
                                        <option value="normal" selected>Normale</option>
                                        <option value="high">Élevée</option>
                                        <option value="urgent">Urgente</option>
                                    </select>
                                    <label for="priority">Priorité *</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <textarea id="message" name="message" class="form-control"
                                        placeholder="Message de la notification" style="height: 100px;" required></textarea>
                                    <label for="message">Message *</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating form-floating-outline">
                                    <select id="recipients" name="recipients[]" class="form-select" multiple>
                                        <option value="all">Tous les utilisateurs</option>
                                        <option value="admins">Administrateurs</option>
                                        <option value="agents">Agents consulaires</option>
                                        <option value="supervisors">Superviseurs</option>
                                    </select>
                                    <label for="recipients">Destinataires</label>
                                </div>
                                <div class="form-text">Maintenez Ctrl pour sélectionner plusieurs destinataires</div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="url" id="action_url" name="action_url" class="form-control"
                                        placeholder="URL d'action">
                                    <label for="action_url">URL d'action</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating form-floating-outline">
                                    <input type="datetime-local" id="scheduled_at" name="scheduled_at" class="form-control">
                                    <label for="scheduled_at">Programmer pour</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="send_email" name="send_email"
                                        checked>
                                    <label class="form-check-label" for="send_email">
                                        Envoyer par email
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-send me-1"></i>Envoyer la notification
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Initialize perfect scrollbar
                if (document.querySelector('.notifications-container')) {
                    new PerfectScrollbar('.notifications-container');
                }

                // Initialize select2 for recipients
                $('#recipients').select2({
                    placeholder: 'Sélectionner les destinataires',
                    allowClear: true
                });

                // Filter notifications
                document.querySelectorAll('input[name="filter"]').forEach(radio => {
                    radio.addEventListener('change', function () {
                        filterNotifications(this.value);
                    });
                });

                // Auto-refresh notifications every 30 seconds
                setInterval(function () {
                    refreshNotifications();
                }, 30000);
            });

            // Filter notifications
            function filterNotifications(filter) {
                const notifications = document.querySelectorAll('.notification-item');

                notifications.forEach(notification => {
                    const isRead = notification.dataset.read === 'true';

                    switch (filter) {
                        case 'unread':
                            notification.style.display = isRead ? 'none' : 'flex';
                            break;
                        case 'read':
                            notification.style.display = isRead ? 'flex' : 'none';
                            break;
                        default:
                            notification.style.display = 'flex';
                    }
                });
            }

            // Mark notification as read
            function markAsRead(notificationId) {
                fetch(`/notifications/${notificationId}/mark-as-read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const notification = document.querySelector(`[data-notification-id="${notificationId}"]`);
                            notification.classList.remove('bg-light');
                            notification.dataset.read = 'true';
                            notification.querySelector('.badge.bg-primary')?.remove();

                            // Update counters
                            updateNotificationCounters();
                        }
                    });
            }

            // Mark notification as unread
            function markAsUnread(notificationId) {
                fetch(`/notifications/${notificationId}/mark-as-unread`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const notification = document.querySelector(`[data-notification-id="${notificationId}"]`);
                            notification.classList.add('bg-light');
                            notification.dataset.read = 'false';

                            // Add unread indicator
                            const timeContainer = notification.querySelector('.d-flex.align-items-center.gap-2');
                            if (!timeContainer.querySelector('.badge.bg-primary')) {
                                const badge = document.createElement('span');
                                badge.className = 'badge bg-primary rounded-pill';
                                badge.style.cssText = 'width: 8px; height: 8px; padding: 0;';
                                timeContainer.insertBefore(badge, timeContainer.firstChild);
                            }

                            // Update counters
                            updateNotificationCounters();
                        }
                    });
            }

            // Mark all as read
            function markAllAsRead() {
                if (confirm('Marquer toutes les notifications comme lues?')) {
                    fetch('/notifications/mark-all-as-read', {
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
                            }
                        });
                }
            }

            // Delete notification
            function deleteNotification(notificationId) {
                if (confirm('Supprimer cette notification?')) {
                    fetch(`/notifications/${notificationId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                document.querySelector(`[data-notification-id="${notificationId}"]`).remove();
                                updateNotificationCounters();
                            }
                        });
                }
            }

            // Clear all read notifications
            function clearAllNotifications() {
                if (confirm('Supprimer toutes les notifications lues?')) {
                    fetch('/notifications/clear-read', {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            }
                        });
                }
            }

            // Export notifications
            function exportNotifications() {
                window.open('/notifications/export', '_blank');
            }

            // Load more notifications
            function loadMoreNotifications() {
                // Implementation for pagination
                console.log('Loading more notifications...');
            }

            // Refresh notifications
            function refreshNotifications() {
                // Implementation for real-time updates
                console.log('Refreshing notifications...');
            }

            // Update notification counters
            function updateNotificationCounters() {
                // Update the counter badges in the stats cards
                fetch('/notifications/counters')
                    .then(response => response.json())
                    .then(data => {
                        // Update counters in the UI
                        console.log('Counters updated:', data);
                    });
            }

            // Save notification settings
            function saveNotificationSettings() {
                const settings = {
                    email_notifications: document.getElementById('emailNotifications').checked,
                    push_notifications: document.getElementById('pushNotifications').checked,
                    sound_notifications: document.getElementById('soundNotifications').checked,
                    auto_mark_read: document.getElementById('autoMarkRead').checked
                };

                fetch('/notifications/settings', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(settings)
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            const toast = document.createElement('div');
                            toast.className = 'toast align-items-center text-white bg-success border-0';
                            toast.innerHTML = `
                <div class="d-flex">
                  <div class="toast-body">Paramètres sauvegardés avec succès!</div>
                  <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
              `;
                            document.body.appendChild(toast);
                            new bootstrap.Toast(toast).show();
                        }
                    });
            }
        </script>
    @endpush
@endsection
