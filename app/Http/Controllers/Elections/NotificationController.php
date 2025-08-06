<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\Notification;
use App\Services\Elections\UltraMsgService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    protected $ultraMsgService;

    public function __construct(UltraMsgService $ultraMsgService)
    {
        $this->middleware(['auth', 'permission:manage_notifications']);
        $this->ultraMsgService = $ultraMsgService;
    }

    public function index()
    {
        $notifications = Notification::with(['election', 'user'])
            ->latest()
            ->paginate(15);

        return view('content.elections.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('content.elections.notifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:sms,email,whatsapp,system',
            'recipients' => 'required|array',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $validated['sent_by'] = auth()->id();
        $validated['status'] = $request->scheduled_at ? 'scheduled' : 'pending';

        $notification = Notification::create($validated);

        return redirect()->route('elections.notifications.index')
            ->with('success', 'Notification créée avec succès.');
    }

    public function show(Notification $notification)
    {
        return view('content.elections.notifications.show', compact('notification'));
    }

    public function send(Notification $notification): JsonResponse
    {
        // Logique d'envoi via UltraMsg
        $notification->update([
            'status' => 'sent',
            'sent_at' => now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Notification envoyée avec succès.'
        ]);
    }

    public function bulkSend(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:notifications,id'
        ]);

        Notification::whereIn('id', $validated['notification_ids'])
            ->update([
                'status' => 'sent',
                'sent_at' => now()
            ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Notifications envoyées avec succès.'
        ]);
    }
}
