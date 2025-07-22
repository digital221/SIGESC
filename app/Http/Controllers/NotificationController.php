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
}
