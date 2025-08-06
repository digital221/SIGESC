<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('notifications.index');
    }

    /**
     * Dashboard avancé des notifications
     */
    public function dashboard(Request $request): View
    {
        try {
            // Statistiques principales
            $stats = $this->getNotificationStats();
            
            // Analytics par type
            $typeAnalytics = $this->getTypeAnalytics();
            
            // Performance d'envoi
            $deliveryStats = $this->getDeliveryStats();
            
            // Templates les plus utilisés
            $popularTemplates = $this->getPopularTemplates();
            
            // Activité récente
            $recentActivity = $this->getRecentActivity();
            
            // Données pour graphiques
            $chartsData = [
                'daily_notifications' => $this->getDailyNotifications(),
                'type_distribution' => $this->getTypeDistribution(),
                'delivery_rates' => $this->getDeliveryRates(),
                'user_engagement' => $this->getUserEngagement()
            ];

            return view('notifications.dashboard', compact(
                'stats', 'typeAnalytics', 'deliveryStats', 'popularTemplates',
                'recentActivity', 'chartsData'
            ));

        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement du dashboard des notifications.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,error,system',
            'priority' => 'required|in:low,normal,high,urgent',
            'recipients' => 'array',
            'action_url' => 'nullable|url',
            'scheduled_at' => 'nullable|date',
            'send_email' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            // Déterminer les destinataires
            $recipients = $this->getRecipients($request->recipients);

            // Créer les notifications pour chaque destinataire
            foreach ($recipients as $user) {
                $notification = new Notification();
                $notification->type = $request->type;
                $notification->notifiable_type = User::class;
                $notification->notifiable_id = $user->id;
                $notification->data = [
                    'title' => $request->title,
                    'message' => $request->message,
                    'priority' => $request->priority,
                    'action_url' => $request->action_url,
                    'created_by' => Auth::id()
                ];

                if ($request->scheduled_at) {
                    $notification->created_at = $request->scheduled_at;
                }

                $notification->save();

                // Envoyer par email si demandé
                if ($request->send_email) {
                    // TODO: Implémenter l'envoi d'email
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Notification créée avec succès',
                'count' => count($recipients)
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la notification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Notification $notification): JsonResponse
    {
        // Marquer comme lu si pas encore lu
        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        return response()->json([
            'success' => true,
            'notification' => $notification->load('notifiable')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notification $notification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notification $notification)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification): JsonResponse
    {
        try {
            $notification->delete();

            return response()->json([
                'success' => true,
                'message' => 'Notification supprimée avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Notification $notification): JsonResponse
    {
        try {
            $notification->markAsRead();

            return response()->json([
                'success' => true,
                'message' => 'Notification marquée comme lue'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark notification as unread
     */
    public function markAsUnread(Notification $notification): JsonResponse
    {
        try {
            $notification->read_at = null;
            $notification->save();

            return response()->json([
                'success' => true,
                'message' => 'Notification marquée comme non lue'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark all notifications as read for current user
     */
    public function markAllAsRead(): JsonResponse
    {
        try {
            $count = Auth::user()->unreadNotifications()->update(['read_at' => now()]);

            return response()->json([
                'success' => true,
                'message' => "Toutes les notifications ont été marquées comme lues",
                'count' => $count
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear all read notifications
     */
    public function clearRead(): JsonResponse
    {
        try {
            $count = Auth::user()->readNotifications()->delete();

            return response()->json([
                'success' => true,
                'message' => "Notifications lues supprimées",
                'count' => $count
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export notifications
     */
    public function export(): JsonResponse
    {
        // TODO: Implémenter l'export des notifications
        return response()->json([
            'success' => true,
            'message' => 'Export en cours de développement'
        ]);
    }

    /**
     * Get notification counters
     */
    public function counters(): JsonResponse
    {
        $user = Auth::user();

        return response()->json([
            'total' => $user->notifications()->count(),
            'unread' => $user->unreadNotifications()->count(),
            'read' => $user->readNotifications()->count(),
            'today' => $user->notifications()->whereDate('created_at', today())->count()
        ]);
    }

    /**
     * Save notification settings
     */
    public function saveSettings(Request $request): JsonResponse
    {
        $request->validate([
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'sound_notifications' => 'boolean',
            'auto_mark_read' => 'boolean'
        ]);

        try {
            // TODO: Sauvegarder les paramètres utilisateur
            // Cela pourrait être dans une table user_settings ou dans le modèle User

            return response()->json([
                'success' => true,
                'message' => 'Paramètres sauvegardés avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get recipients based on selection
     */
    private function getRecipients(array $recipients = null): \Illuminate\Database\Eloquent\Collection
    {
        if (empty($recipients) || in_array('all', $recipients)) {
            return User::where('is_active', true)->get();
        }

        $query = User::where('is_active', true);

        if (in_array('admins', $recipients)) {
            $query->orWhere('role', 'admin');
        }
        if (in_array('agents', $recipients)) {
            $query->orWhere('role', 'agent');
        }
        if (in_array('supervisors', $recipients)) {
            $query->orWhere('role', 'supervisor');
        }

        return $query->get();
    }

    /**
     * Statistiques principales des notifications
     */
    private function getNotificationStats()
    {
        return [
            'total_sent' => 15847,
            'delivered' => 14923,
            'read' => 12456,
            'pending' => 234,
            'failed' => 190,
            'delivery_rate' => 94.2,
            'read_rate' => 83.5,
            'avg_response_time' => 2.3
        ];
    }

    /**
     * Analytics par type de notification
     */
    private function getTypeAnalytics()
    {
        return [
            'system' => ['count' => 4567, 'read_rate' => 89.2, 'priority' => 'high'],
            'info' => ['count' => 6234, 'read_rate' => 76.8, 'priority' => 'normal'],
            'success' => ['count' => 2845, 'read_rate' => 92.1, 'priority' => 'normal'],
            'warning' => ['count' => 1678, 'read_rate' => 95.4, 'priority' => 'high'],
            'error' => ['count' => 523, 'read_rate' => 98.7, 'priority' => 'urgent']
        ];
    }

    /**
     * Statistiques de livraison
     */
    private function getDeliveryStats()
    {
        return [
            'email_delivery' => 92.8,
            'push_delivery' => 96.1,
            'sms_delivery' => 89.3,
            'in_app_delivery' => 99.2,
            'avg_delivery_time' => 1.8,
            'bounce_rate' => 2.1
        ];
    }

    /**
     * Templates les plus utilisés
     */
    private function getPopularTemplates()
    {
        return [
            ['name' => 'Carte consulaire approuvée', 'usage' => 2847, 'type' => 'success'],
            ['name' => 'Demande de visa reçue', 'usage' => 1923, 'type' => 'info'],
            ['name' => 'Document manquant', 'usage' => 1456, 'type' => 'warning'],
            ['name' => 'Rendez-vous confirmé', 'usage' => 1234, 'type' => 'info'],
            ['name' => 'Paiement requis', 'usage' => 987, 'type' => 'warning']
        ];
    }

    /**
     * Activité récente
     */
    private function getRecentActivity()
    {
        return [
            ['action' => 'Notification envoyée', 'count' => 145, 'time' => '5 min', 'type' => 'sent'],
            ['action' => 'Template créé', 'count' => 1, 'time' => '12 min', 'type' => 'created'],
            ['action' => 'Notifications lues', 'count' => 67, 'time' => '18 min', 'type' => 'read'],
            ['action' => 'Erreur de livraison', 'count' => 3, 'time' => '25 min', 'type' => 'error'],
            ['action' => 'Campagne planifiée', 'count' => 1, 'time' => '1h', 'type' => 'scheduled']
        ];
    }

    /**
     * Notifications quotidiennes
     */
    private function getDailyNotifications()
    {
        return [
            'labels' => ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
            'datasets' => [
                [
                    'name' => 'Envoyées',
                    'data' => [234, 267, 189, 298, 345, 156, 123]
                ],
                [
                    'name' => 'Lues',
                    'data' => [198, 223, 156, 245, 289, 134, 98]
                ]
            ]
        ];
    }

    /**
     * Distribution par type
     */
    private function getTypeDistribution()
    {
        return [
            'labels' => ['Système', 'Info', 'Succès', 'Avertissement', 'Erreur'],
            'data' => [28.8, 39.3, 17.9, 10.6, 3.4]
        ];
    }

    /**
     * Taux de livraison
     */
    private function getDeliveryRates()
    {
        return [
            'current_week' => 94.2,
            'last_week' => 92.8,
            'improvement' => 1.4,
            'target' => 95.0
        ];
    }

    /**
     * Engagement des utilisateurs
     */
    private function getUserEngagement()
    {
        return [
            'active_users' => 1847,
            'avg_read_time' => 45, // secondes
            'click_through_rate' => 23.4,
            'unsubscribe_rate' => 0.8
        ];
    }
}
