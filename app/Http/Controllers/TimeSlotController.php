<?php

namespace App\Http\Controllers;

use App\Models\TimeSlot;
use App\Models\Appointment;
use App\Models\ConsularPost;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class TimeSlotController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view time-slots', ['only' => ['index', 'show']]);
        $this->middleware('permission:create time-slots', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit time-slots', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete time-slots', ['only' => ['destroy']]);
        $this->middleware('permission:manage time-slots', ['only' => ['activate', 'deactivate', 'generateSlots', 'bulkCreate']]);
    }

    /**
     * Display a listing of time slots
     */
    public function index(Request $request): View
    {
        $query = TimeSlot::with(['createdBy', 'appointments']);

        // Filtres
        if ($request->filled('service_type')) {
            $query->byServiceType($request->service_type);
        }

        if ($request->filled('date')) {
            $query->byDate($request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->available();
            } elseif ($request->availability === 'full') {
                $query->full();
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('service_type', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $timeSlots = $query->orderBy('date', 'desc')
                          ->orderBy('start_time', 'asc')
                          ->paginate(20);

        // Statistiques
        $stats = [
            'total' => TimeSlot::count(),
            'active' => TimeSlot::active()->count(),
            'available' => TimeSlot::available()->count(),
            'full' => TimeSlot::full()->count(),
            'today' => TimeSlot::today()->count(),
            'upcoming' => TimeSlot::upcoming()->count()
        ];

        // Types de services
        $serviceTypes = [
            'visa' => 'Visa',
            'consular_card' => 'Carte Consulaire',
            'civil_status' => 'État Civil',
            'legalization' => 'Légalisation',
            'consular_certificate' => 'Certificat Consulaire',
            'passport' => 'Passeport',
            'social_affairs' => 'Affaires Sociales',
            'general_inquiry' => 'Renseignement Général'
        ];

        return view('content.appointments.time-slots.index', compact(
            'timeSlots', 'stats', 'serviceTypes'
        ));
    }

    /**
     * Show the form for creating a new time slot
     */
    public function create(): View
    {
        $serviceTypes = [
            'visa' => 'Visa',
            'consular_card' => 'Carte Consulaire',
            'civil_status' => 'État Civil',
            'legalization' => 'Légalisation',
            'consular_certificate' => 'Certificat Consulaire',
            'passport' => 'Passeport',
            'social_affairs' => 'Affaires Sociales',
            'general_inquiry' => 'Renseignement Général'
        ];

        $consularPosts = ConsularPost::active()->get();

        return view('content.appointments.time-slots.create', compact(
            'serviceTypes', 'consularPosts'
        ));
    }

    /**
     * Store a newly created time slot
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'service_type' => 'required|string|in:visa,consular_card,civil_status,legalization,consular_certificate,passport,social_affairs,general_inquiry',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'capacity' => 'required|integer|min:1|max:50',
            'notes' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            DB::beginTransaction();

            // Vérifier les conflits de créneaux
            $conflicts = TimeSlot::where('date', $request->date)
                                ->where('service_type', $request->service_type)
                                ->where(function($query) use ($request) {
                                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                                          ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                                          ->orWhere(function($q) use ($request) {
                                              $q->where('start_time', '<=', $request->start_time)
                                                ->where('end_time', '>=', $request->end_time);
                                          });
                                })
                                ->exists();

            if ($conflicts) {
                DB::rollBack();
                return redirect()->back()
                               ->withErrors(['time_conflict' => 'Un créneau existe déjà pour cette période.'])
                               ->withInput();
            }

            $timeSlot = TimeSlot::create([
                'service_type' => $request->service_type,
                'date' => $request->date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'capacity' => $request->capacity,
                'booked' => 0,
                'is_available' => true,
                'status' => 'active',
                'notes' => $request->notes,
                'created_by' => Auth::id()
            ]);

            DB::commit();

            return redirect()->route('time-slots.index')
                           ->with('success', 'Créneau horaire créé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                           ->withErrors(['error' => 'Erreur lors de la création du créneau.'])
                           ->withInput();
        }
    }

    /**
     * Display the specified time slot
     */
    public function show(TimeSlot $timeSlot): View
    {
        $timeSlot->load(['createdBy', 'appointments.citizen']);

        // Statistiques du créneau
        $stats = [
            'appointments_count' => $timeSlot->appointments->count(),
            'occupancy_rate' => $timeSlot->occupancy_rate,
            'remaining_capacity' => $timeSlot->remaining_capacity,
            'completed_appointments' => $timeSlot->appointments->where('status', 'completed')->count(),
            'cancelled_appointments' => $timeSlot->appointments->where('status', 'cancelled')->count(),
            'no_show_appointments' => $timeSlot->appointments->where('status', 'no_show')->count()
        ];

        return view('content.appointments.time-slots.show', compact('timeSlot', 'stats'));
    }

    /**
     * Show the form for editing the specified time slot
     */
    public function edit(TimeSlot $timeSlot): View
    {
        $serviceTypes = [
            'visa' => 'Visa',
            'consular_card' => 'Carte Consulaire',
            'civil_status' => 'État Civil',
            'legalization' => 'Légalisation',
            'consular_certificate' => 'Certificat Consulaire',
            'passport' => 'Passeport',
            'social_affairs' => 'Affaires Sociales',
            'general_inquiry' => 'Renseignement Général'
        ];

        return view('content.appointments.time-slots.edit', compact('timeSlot', 'serviceTypes'));
    }

    /**
     * Update the specified time slot
     */
    public function update(Request $request, TimeSlot $timeSlot): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'service_type' => 'required|string|in:visa,consular_card,civil_status,legalization,consular_certificate,passport,social_affairs,general_inquiry',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'capacity' => 'required|integer|min:1|max:50',
            'notes' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            DB::beginTransaction();

            // Vérifier si la nouvelle capacité est suffisante
            if ($request->capacity < $timeSlot->booked) {
                DB::rollBack();
                return redirect()->back()
                               ->withErrors(['capacity' => "La capacité ne peut pas être inférieure au nombre de réservations existantes ({$timeSlot->booked})."])
                               ->withInput();
            }

            // Vérifier les conflits de créneaux (exclure le créneau actuel)
            $conflicts = TimeSlot::where('id', '!=', $timeSlot->id)
                                ->where('date', $request->date)
                                ->where('service_type', $request->service_type)
                                ->where(function($query) use ($request) {
                                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                                          ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                                          ->orWhere(function($q) use ($request) {
                                              $q->where('start_time', '<=', $request->start_time)
                                                ->where('end_time', '>=', $request->end_time);
                                          });
                                })
                                ->exists();

            if ($conflicts) {
                DB::rollBack();
                return redirect()->back()
                               ->withErrors(['time_conflict' => 'Un créneau existe déjà pour cette période.'])
                               ->withInput();
            }

            $timeSlot->update([
                'service_type' => $request->service_type,
                'date' => $request->date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'capacity' => $request->capacity,
                'notes' => $request->notes
            ]);

            DB::commit();

            return redirect()->route('time-slots.show', $timeSlot)
                           ->with('success', 'Créneau horaire mis à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                           ->withErrors(['error' => 'Erreur lors de la mise à jour du créneau.'])
                           ->withInput();
        }
    }

    /**
     * Remove the specified time slot
     */
    public function destroy(TimeSlot $timeSlot): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Vérifier s'il y a des rendez-vous associés
            if ($timeSlot->appointments()->exists()) {
                DB::rollBack();
                return redirect()->back()
                               ->withErrors(['error' => 'Impossible de supprimer un créneau avec des rendez-vous associés.']);
            }

            $timeSlot->delete();

            DB::commit();

            return redirect()->route('time-slots.index')
                           ->with('success', 'Créneau horaire supprimé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                           ->withErrors(['error' => 'Erreur lors de la suppression du créneau.']);
        }
    }

    /**
     * Activate a time slot
     */
    public function activate(TimeSlot $timeSlot): JsonResponse
    {
        try {
            $timeSlot->update([
                'status' => 'active',
                'is_available' => true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Créneau activé avec succès.',
                'status' => $timeSlot->status_label,
                'status_color' => $timeSlot->status_color
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'activation du créneau.'
            ], 500);
        }
    }

    /**
     * Deactivate a time slot
     */
    public function deactivate(TimeSlot $timeSlot): JsonResponse
    {
        try {
            $timeSlot->update([
                'status' => 'blocked',
                'is_available' => false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Créneau désactivé avec succès.',
                'status' => $timeSlot->status_label,
                'status_color' => $timeSlot->status_color
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la désactivation du créneau.'
            ], 500);
        }
    }

    /**
     * Book a time slot
     */
    public function book(TimeSlot $timeSlot): JsonResponse
    {
        try {
            DB::beginTransaction();

            if (!$timeSlot->is_available || $timeSlot->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce créneau n\'est pas disponible.'
                ], 400);
            }

            if ($timeSlot->booked >= $timeSlot->capacity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce créneau est complet.'
                ], 400);
            }

            $timeSlot->increment('booked');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Créneau réservé avec succès.',
                'booked' => $timeSlot->booked,
                'remaining_capacity' => $timeSlot->remaining_capacity,
                'occupancy_rate' => $timeSlot->occupancy_rate
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réservation du créneau.'
            ], 500);
        }
    }

    /**
     * Unbook a time slot
     */
    public function unbook(TimeSlot $timeSlot): JsonResponse
    {
        try {
            DB::beginTransaction();

            if ($timeSlot->booked <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune réservation à annuler.'
                ], 400);
            }

            $timeSlot->decrement('booked');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation annulée avec succès.',
                'booked' => $timeSlot->booked,
                'remaining_capacity' => $timeSlot->remaining_capacity,
                'occupancy_rate' => $timeSlot->occupancy_rate
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'annulation de la réservation.'
            ], 500);
        }
    }

    /**
     * Generate time slots for a week
     */
    public function generateSlots(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'service_type' => 'required|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'slot_duration' => 'required|integer|min:15|max:240',
            'capacity' => 'required|integer|min:1|max:50',
            'working_days' => 'required|array|min:1',
            'working_days.*' => 'integer|min:1|max:7'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            $startTime = Carbon::parse($request->start_time);
            $endTime = Carbon::parse($request->end_time);
            $slotDuration = $request->slot_duration;
            $workingDays = $request->working_days;

            $createdSlots = 0;
            $skippedSlots = 0;

            $currentDate = $startDate->copy();
            while ($currentDate->lte($endDate)) {
                // Vérifier si c'est un jour de travail (1=Lundi, 7=Dimanche)
                if (in_array($currentDate->dayOfWeekIso, $workingDays)) {
                    $currentTime = $startTime->copy();
                    
                    while ($currentTime->lt($endTime)) {
                        $slotEndTime = $currentTime->copy()->addMinutes($slotDuration);
                        
                        if ($slotEndTime->gt($endTime)) {
                            break;
                        }

                        // Vérifier si le créneau existe déjà
                        $exists = TimeSlot::where('date', $currentDate->format('Y-m-d'))
                                         ->where('service_type', $request->service_type)
                                         ->where('start_time', $currentTime->format('H:i'))
                                         ->where('end_time', $slotEndTime->format('H:i'))
                                         ->exists();

                        if (!$exists) {
                            TimeSlot::create([
                                'service_type' => $request->service_type,
                                'date' => $currentDate->format('Y-m-d'),
                                'start_time' => $currentTime->format('H:i'),
                                'end_time' => $slotEndTime->format('H:i'),
                                'capacity' => $request->capacity,
                                'booked' => 0,
                                'is_available' => true,
                                'status' => 'active',
                                'created_by' => Auth::id()
                            ]);
                            $createdSlots++;
                        } else {
                            $skippedSlots++;
                        }

                        $currentTime->addMinutes($slotDuration);
                    }
                }
                
                $currentDate->addDay();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Génération terminée. {$createdSlots} créneaux créés, {$skippedSlots} ignorés (déjà existants).",
                'created' => $createdSlots,
                'skipped' => $skippedSlots
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération des créneaux.'
            ], 500);
        }
    }

    /**
     * Bulk create time slots
     */
    public function bulkCreate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'slots' => 'required|array|min:1',
            'slots.*.service_type' => 'required|string',
            'slots.*.date' => 'required|date|after_or_equal:today',
            'slots.*.start_time' => 'required|date_format:H:i',
            'slots.*.end_time' => 'required|date_format:H:i|after:slots.*.start_time',
            'slots.*.capacity' => 'required|integer|min:1|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $createdSlots = 0;
            $skippedSlots = 0;
            $errors = [];

            foreach ($request->slots as $index => $slotData) {
                // Vérifier les conflits
                $conflicts = TimeSlot::where('date', $slotData['date'])
                                    ->where('service_type', $slotData['service_type'])
                                    ->where(function($query) use ($slotData) {
                                        $query->whereBetween('start_time', [$slotData['start_time'], $slotData['end_time']])
                                              ->orWhereBetween('end_time', [$slotData['start_time'], $slotData['end_time']])
                                              ->orWhere(function($q) use ($slotData) {
                                                  $q->where('start_time', '<=', $slotData['start_time'])
                                                    ->where('end_time', '>=', $slotData['end_time']);
                                              });
                                    })
                                    ->exists();

                if ($conflicts) {
                    $errors[] = "Conflit détecté pour le créneau #" . ($index + 1);
                    $skippedSlots++;
                    continue;
                }

                TimeSlot::create([
                    'service_type' => $slotData['service_type'],
                    'date' => $slotData['date'],
                    'start_time' => $slotData['start_time'],
                    'end_time' => $slotData['end_time'],
                    'capacity' => $slotData['capacity'],
                    'booked' => 0,
                    'is_available' => true,
                    'status' => 'active',
                    'notes' => $slotData['notes'] ?? null,
                    'created_by' => Auth::id()
                ]);
                $createdSlots++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Création en lot terminée. {$createdSlots} créneaux créés, {$skippedSlots} ignorés.",
                'created' => $createdSlots,
                'skipped' => $skippedSlots,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création en lot des créneaux.'
            ], 500);
        }
    }

    /**
     * Get availability for a specific date
     */
    public function getAvailability(Request $request, string $date): JsonResponse
    {
        try {
            $query = TimeSlot::byDate($date)->available();

            if ($request->filled('service_type')) {
                $query->byServiceType($request->service_type);
            }

            $timeSlots = $query->orderBy('start_time')->get();

            $availability = $timeSlots->map(function ($slot) {
                return [
                    'id' => $slot->id,
                    'service_type' => $slot->service_type,
                    'service_type_label' => $slot->service_type_label,
                    'start_time' => $slot->start_time->format('H:i'),
                    'end_time' => $slot->end_time->format('H:i'),
                    'formatted_time_range' => $slot->formatted_time_range,
                    'capacity' => $slot->capacity,
                    'booked' => $slot->booked,
                    'remaining_capacity' => $slot->remaining_capacity,
                    'occupancy_rate' => $slot->occupancy_rate,
                    'is_available' => $slot->is_available,
                    'availability_status' => $slot->availability_status,
                    'availability_color' => $slot->availability_color
                ];
            });

            return response()->json([
                'success' => true,
                'date' => $date,
                'slots' => $availability,
                'total_slots' => $availability->count(),
                'available_slots' => $availability->where('remaining_capacity', '>', 0)->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la disponibilité.'
            ], 500);
        }
    }

    /**
     * Get time slots by service type
     */
    public function byServiceType(Request $request, string $serviceType): JsonResponse
    {
        try {
            $query = TimeSlot::byServiceType($serviceType)->available();

            if ($request->filled('date')) {
                $query->byDate($request->date);
            } else {
                $query->upcoming();
            }

            $timeSlots = $query->orderBy('date')
                              ->orderBy('start_time')
                              ->get();

            $slots = $timeSlots->map(function ($slot) {
                return [
                    'id' => $slot->id,
                    'date' => $slot->date->format('Y-m-d'),
                    'date_formatted' => $slot->date->format('d/m/Y'),
                    'start_time' => $slot->start_time->format('H:i'),
                    'end_time' => $slot->end_time->format('H:i'),
                    'formatted_time_range' => $slot->formatted_time_range,
                    'capacity' => $slot->capacity,
                    'booked' => $slot->booked,
                    'remaining_capacity' => $slot->remaining_capacity,
                    'occupancy_rate' => $slot->occupancy_rate,
                    'availability_status' => $slot->availability_status,
                    'availability_color' => $slot->availability_color
                ];
            });

            return response()->json([
                'success' => true,
                'service_type' => $serviceType,
                'slots' => $slots,
                'total_slots' => $slots->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des créneaux.'
            ], 500);
        }
    }
}
