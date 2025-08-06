<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\TimeSlot;
use App\Models\Citizen;
use App\Models\ReceptionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_appointments')->only(['index', 'show', 'dashboard']);
        $this->middleware('permission:create_appointments')->only(['create', 'store']);
        $this->middleware('permission:edit_appointments')->only(['edit', 'update']);
        $this->middleware('permission:delete_appointments')->only(['destroy']);
        $this->middleware('permission:manage_appointments')->only([
            'confirm', 'checkIn', 'startService', 'complete', 'cancel', 'markAsNoShow', 'reschedule'
        ]);
    }

    /**
     * Afficher la liste des rendez-vous
     */
    public function index(Request $request): View
    {
        $query = Appointment::with(['timeSlot', 'citizen', 'assignedTo', 'createdBy']);

        // Filtres
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('service_type')) {
            $query->byServiceType($request->service_type);
        }

        if ($request->filled('priority')) {
            $query->byPriority($request->priority);
        }

        if ($request->filled('date_from')) {
            $query->whereHas('timeSlot', function ($q) use ($request) {
                $q->where('date', '>=', $request->date_from);
            });
        }

        if ($request->filled('date_to')) {
            $query->whereHas('timeSlot', function ($q) use ($request) {
                $q->where('date', '<=', $request->date_to);
            });
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $appointments = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistiques rapides
        $stats = [
            'total' => Appointment::count(),
            'today' => Appointment::today()->count(),
            'upcoming' => Appointment::upcoming()->count(),
            'completed' => Appointment::completed()->count(),
            'cancelled' => Appointment::cancelled()->count(),
            'no_show' => Appointment::noShow()->count()
        ];

        // Répartition par service
        $serviceStats = Appointment::select('service_type', DB::raw('count(*) as count'))
                                 ->groupBy('service_type')
                                 ->get()
                                 ->pluck('count', 'service_type')
                                 ->toArray();

        return view('content.appointments.index', compact('appointments', 'stats', 'serviceStats'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create(): View
    {
        $services = [
            'visa' => 'Visa',
            'consular_card' => 'Carte Consulaire',
            'civil_status' => 'État Civil',
            'legalization' => 'Légalisation',
            'consular_certificate' => 'Certificat Consulaire',
            'passport' => 'Passeport',
            'social_affairs' => 'Affaires Sociales',
            'general_inquiry' => 'Renseignement Général'
        ];

        $citizens = Citizen::select('id', 'first_name', 'last_name', 'email', 'card_number')
                          ->orderBy('last_name')
                          ->get();

        return view('content.appointments.create', compact('services', 'citizens'));
    }

    /**
     * Enregistrer un nouveau rendez-vous
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'time_slot_id' => 'required|exists:time_slots,id',
            'service_type' => 'required|string|max:50',
            'booking_method' => 'required|in:online,phone,walk_in,agent',
            'citizen_id' => 'nullable|exists:citizens,id',
            'citizen_name' => 'required_without:citizen_id|string|max:255',
            'citizen_email' => 'nullable|email|max:255',
            'citizen_phone' => 'nullable|string|max:20',
            'citizen_card_number' => 'nullable|string|max:50',
            'purpose' => 'nullable|string|max:1000',
            'special_requests' => 'nullable|string|max:1000',
            'priority' => 'required|in:normal,urgent,vip',
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            DB::beginTransaction();

            // Vérifier la disponibilité du créneau
            $timeSlot = TimeSlot::findOrFail($request->time_slot_id);
            if (!$timeSlot->canBook()) {
                return redirect()->back()
                               ->with('error', 'Ce créneau n\'est plus disponible.')
                               ->withInput();
            }

            // Créer le rendez-vous
            $appointment = Appointment::create([
                'time_slot_id' => $request->time_slot_id,
                'citizen_id' => $request->citizen_id,
                'service_type' => $request->service_type,
                'booking_method' => $request->booking_method,
                'citizen_name' => $request->citizen_name,
                'citizen_email' => $request->citizen_email,
                'citizen_phone' => $request->citizen_phone,
                'citizen_card_number' => $request->citizen_card_number,
                'purpose' => $request->purpose,
                'special_requests' => $request->special_requests,
                'priority' => $request->priority,
                'assigned_to' => $request->assigned_to,
                'created_by' => auth()->id(),
                'status' => 'scheduled'
            ]);

            // Réserver le créneau
            $timeSlot->book();

            DB::commit();

            return redirect()->route('appointments.show', $appointment)
                           ->with('success', 'Rendez-vous créé avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Erreur lors de la création du rendez-vous: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Afficher un rendez-vous
     */
    public function show(Appointment $appointment): View
    {
        $appointment->load(['timeSlot', 'citizen', 'assignedTo', 'createdBy', 'updatedBy', 'receptionLogs']);
        
        return view('content.appointments.show', compact('appointment'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Appointment $appointment): View
    {
        if (!$appointment->canBeModified()) {
            abort(403, 'Ce rendez-vous ne peut plus être modifié.');
        }

        $services = [
            'visa' => 'Visa',
            'consular_card' => 'Carte Consulaire',
            'civil_status' => 'État Civil',
            'legalization' => 'Légalisation',
            'consular_certificate' => 'Certificat Consulaire',
            'passport' => 'Passeport',
            'social_affairs' => 'Affaires Sociales',
            'general_inquiry' => 'Renseignement Général'
        ];

        $citizens = Citizen::select('id', 'first_name', 'last_name', 'email', 'card_number')
                          ->orderBy('last_name')
                          ->get();

        $availableTimeSlots = TimeSlot::byServiceType($appointment->service_type)
                                    ->available()
                                    ->upcoming()
                                    ->orderBy('date')
                                    ->orderBy('start_time')
                                    ->get();

        return view('content.appointments.edit', compact('appointment', 'services', 'citizens', 'availableTimeSlots'));
    }

    /**
     * Mettre à jour un rendez-vous
     */
    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        if (!$appointment->canBeModified()) {
            return redirect()->back()->with('error', 'Ce rendez-vous ne peut plus être modifié.');
        }

        $validator = Validator::make($request->all(), [
            'time_slot_id' => 'required|exists:time_slots,id',
            'service_type' => 'required|string|max:50',
            'citizen_id' => 'nullable|exists:citizens,id',
            'citizen_name' => 'required_without:citizen_id|string|max:255',
            'citizen_email' => 'nullable|email|max:255',
            'citizen_phone' => 'nullable|string|max:20',
            'citizen_card_number' => 'nullable|string|max:50',
            'purpose' => 'nullable|string|max:1000',
            'special_requests' => 'nullable|string|max:1000',
            'priority' => 'required|in:normal,urgent,vip',
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            DB::beginTransaction();

            // Si le créneau change, gérer la réservation
            if ($appointment->time_slot_id != $request->time_slot_id) {
                $newTimeSlot = TimeSlot::findOrFail($request->time_slot_id);
                if (!$newTimeSlot->canBook()) {
                    return redirect()->back()
                                   ->with('error', 'Le nouveau créneau n\'est plus disponible.')
                                   ->withInput();
                }

                // Libérer l'ancien créneau et réserver le nouveau
                $appointment->timeSlot->unbook();
                $newTimeSlot->book();
            }

            $appointment->update([
                'time_slot_id' => $request->time_slot_id,
                'citizen_id' => $request->citizen_id,
                'service_type' => $request->service_type,
                'citizen_name' => $request->citizen_name,
                'citizen_email' => $request->citizen_email,
                'citizen_phone' => $request->citizen_phone,
                'citizen_card_number' => $request->citizen_card_number,
                'purpose' => $request->purpose,
                'special_requests' => $request->special_requests,
                'priority' => $request->priority,
                'assigned_to' => $request->assigned_to,
                'updated_by' => auth()->id()
            ]);

            DB::commit();

            return redirect()->route('appointments.show', $appointment)
                           ->with('success', 'Rendez-vous mis à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Supprimer un rendez-vous
     */
    public function destroy(Appointment $appointment): RedirectResponse
    {
        if (!$appointment->canBeCancelled()) {
            return redirect()->back()->with('error', 'Ce rendez-vous ne peut pas être supprimé.');
        }

        try {
            DB::beginTransaction();

            // Libérer le créneau
            $appointment->timeSlot->unbook();

            // Supprimer le rendez-vous
            $appointment->delete();

            DB::commit();

            return redirect()->route('appointments.index')
                           ->with('success', 'Rendez-vous supprimé avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Dashboard des rendez-vous
     */
    public function dashboard(Request $request): View
    {
        // Période de filtrage
        $period = $request->get('period', '30');
        $startDate = now()->subDays($period);

        // KPIs principaux
        $stats = [
            'total_appointments' => Appointment::where('created_at', '>=', $startDate)->count(),
            'today_appointments' => Appointment::today()->count(),
            'completed_appointments' => Appointment::completed()->where('created_at', '>=', $startDate)->count(),
            'cancelled_appointments' => Appointment::cancelled()->where('created_at', '>=', $startDate)->count(),
            'no_show_rate' => $this->calculateNoShowRate($startDate),
            'average_waiting_time' => $this->calculateAverageWaitingTime($startDate),
            'completion_rate' => $this->calculateCompletionRate($startDate)
        ];

        // Graphique évolution mensuelle
        $monthlyData = $this->getMonthlyAppointmentsData();

        // Répartition par service
        $serviceDistribution = Appointment::select('service_type', DB::raw('count(*) as count'))
                                        ->where('created_at', '>=', $startDate)
                                        ->groupBy('service_type')
                                        ->get();

        // Répartition par statut
        $statusDistribution = Appointment::select('status', DB::raw('count(*) as count'))
                                       ->where('created_at', '>=', $startDate)
                                       ->groupBy('status')
                                       ->get();

        // Prochains rendez-vous
        $upcomingAppointments = Appointment::with(['timeSlot', 'citizen'])
                                         ->upcoming()
                                         ->orderBy('created_at')
                                         ->limit(10)
                                         ->get();

        // Rendez-vous en retard
        $overdueAppointments = Appointment::with(['timeSlot', 'citizen'])
                                        ->overdue()
                                        ->limit(5)
                                        ->get();

        return view('content.appointments.dashboard', compact(
            'stats', 'monthlyData', 'serviceDistribution', 'statusDistribution',
            'upcomingAppointments', 'overdueAppointments'
        ));
    }

    /**
     * Actions workflow AJAX
     */

    /**
     * Confirmer un rendez-vous
     */
    public function confirm(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->confirm()) {
            return response()->json([
                'success' => true,
                'message' => 'Rendez-vous confirmé avec succès',
                'appointment' => $appointment->fresh()->load('timeSlot')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de confirmer ce rendez-vous'
        ], 400);
    }

    /**
     * Enregistrer l'arrivée (check-in)
     */
    public function checkIn(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->checkIn()) {
            return response()->json([
                'success' => true,
                'message' => 'Arrivée enregistrée avec succès',
                'appointment' => $appointment->fresh()->load('timeSlot')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible d\'enregistrer l\'arrivée'
        ], 400);
    }

    /**
     * Démarrer le service
     */
    public function startService(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->startService()) {
            return response()->json([
                'success' => true,
                'message' => 'Service démarré avec succès',
                'appointment' => $appointment->fresh()->load('timeSlot')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de démarrer le service'
        ], 400);
    }

    /**
     * Terminer le service
     */
    public function complete(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->complete()) {
            return response()->json([
                'success' => true,
                'message' => 'Service terminé avec succès',
                'appointment' => $appointment->fresh()->load('timeSlot')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de terminer le service'
        ], 400);
    }

    /**
     * Annuler un rendez-vous
     */
    public function cancel(Request $request, Appointment $appointment): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if ($appointment->cancel($request->reason)) {
            return response()->json([
                'success' => true,
                'message' => 'Rendez-vous annulé avec succès',
                'appointment' => $appointment->fresh()->load('timeSlot')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible d\'annuler ce rendez-vous'
        ], 400);
    }

    /**
     * Marquer comme absent (no-show)
     */
    public function markAsNoShow(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->markAsNoShow()) {
            return response()->json([
                'success' => true,
                'message' => 'Rendez-vous marqué comme absent',
                'appointment' => $appointment->fresh()->load('timeSlot')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de marquer comme absent'
        ], 400);
    }

    /**
     * Reprogrammer un rendez-vous
     */
    public function reschedule(Request $request, Appointment $appointment): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'new_time_slot_id' => 'required|exists:time_slots,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $newTimeSlot = TimeSlot::findOrFail($request->new_time_slot_id);
            
            if (!$newTimeSlot->canBook()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le nouveau créneau n\'est plus disponible'
                ], 400);
            }

            if ($appointment->reschedule($newTimeSlot)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Rendez-vous reprogrammé avec succès',
                    'appointment' => $appointment->fresh()->load('timeSlot')
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la reprogrammation: ' . $e->getMessage()
            ], 500);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de reprogrammer ce rendez-vous'
        ], 400);
    }

    /**
     * API pour obtenir les créneaux disponibles
     */
    public function getAvailableSlots(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'service_type' => 'required|string',
            'date' => 'required|date|after_or_equal:today'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $slots = TimeSlot::getAvailableSlotsForService(
            $request->service_type,
            Carbon::parse($request->date)
        );

        return response()->json([
            'success' => true,
            'slots' => $slots->map(function ($slot) {
                return [
                    'id' => $slot->id,
                    'time_range' => $slot->formatted_time_range,
                    'remaining_capacity' => $slot->remaining_capacity,
                    'occupancy_rate' => $slot->occupancy_rate
                ];
            })
        ]);
    }

    /**
     * Scan QR Code pour check-in
     */
    public function scanQRCheckIn(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'card_number' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Rechercher un rendez-vous pour aujourd'hui avec ce numéro de carte
        $appointment = Appointment::where('citizen_card_number', $request->card_number)
                                ->whereHas('timeSlot', function ($q) {
                                    $q->whereDate('date', today());
                                })
                                ->whereIn('status', ['scheduled', 'confirmed'])
                                ->first();

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun rendez-vous trouvé pour aujourd\'hui avec ce numéro de carte'
            ], 404);
        }

        if ($appointment->checkIn()) {
            return response()->json([
                'success' => true,
                'message' => 'Check-in effectué avec succès',
                'appointment' => $appointment->fresh()->load(['timeSlot', 'citizen'])
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible d\'effectuer le check-in'
        ], 400);
    }

    /**
     * Méthodes privées pour les calculs statistiques
     */
    private function calculateNoShowRate($startDate): float
    {
        $totalAppointments = Appointment::where('created_at', '>=', $startDate)
                                      ->whereIn('status', ['completed', 'no_show'])
                                      ->count();
        
        if ($totalAppointments === 0) {
            return 0;
        }

        $noShowCount = Appointment::noShow()->where('created_at', '>=', $startDate)->count();
        
        return round(($noShowCount / $totalAppointments) * 100, 2);
    }

    private function calculateAverageWaitingTime($startDate): int
    {
        $appointments = Appointment::whereNotNull('checked_in_at')
                                 ->whereNotNull('started_at')
                                 ->where('created_at', '>=', $startDate)
                                 ->get();

        if ($appointments->isEmpty()) {
            return 0;
        }

        $totalWaitingTime = $appointments->sum('waiting_time');
        
        return round($totalWaitingTime / $appointments->count());
    }

    private function calculateCompletionRate($startDate): float
    {
        $totalAppointments = Appointment::where('created_at', '>=', $startDate)
                                      ->whereIn('status', ['completed', 'cancelled', 'no_show'])
                                      ->count();
        
        if ($totalAppointments === 0) {
            return 0;
        }

        $completedCount = Appointment::completed()->where('created_at', '>=', $startDate)->count();
        
        return round(($completedCount / $totalAppointments) * 100, 2);
    }

    private function getMonthlyAppointmentsData(): array
    {
        $data = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = Appointment::whereYear('created_at', $date->year)
                              ->whereMonth('created_at', $date->month)
                              ->count();
            
            $data[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }
        
        return $data;
    }
}
