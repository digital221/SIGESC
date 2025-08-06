<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\Voter;
use App\Models\VotingStation;
use App\Services\Elections\UltraMsgService;
use App\Services\Elections\VoterAssignmentService;
use App\Services\Elections\ExportService;
use App\Services\Elections\GeolocationService;
use Exception;

class VoterManagementController extends Controller
{
    private UltraMsgService $ultraMsgService;
    private VoterAssignmentService $assignmentService;
    private ExportService $exportService;
    private GeolocationService $geolocationService;

    public function __construct(
        UltraMsgService $ultraMsgService,
        VoterAssignmentService $assignmentService,
        ExportService $exportService,
        GeolocationService $geolocationService
    ) {
        $this->middleware('auth');
        $this->middleware('permission:view_voters')->only(['index', 'show']);
        $this->middleware('permission:create_voters')->only(['create', 'store']);
        $this->middleware('permission:edit_voters')->only(['edit', 'update']);
        $this->middleware('permission:approve_voters')->only(['approve', 'reject', 'suspend']);
        $this->middleware('permission:import_voters')->only(['import', 'processImport']);

        $this->ultraMsgService = $ultraMsgService;
        $this->assignmentService = $assignmentService;
        $this->exportService = $exportService;
        $this->geolocationService = $geolocationService;
    }

    /**
     * Liste des électeurs avec filtres avancés
     */
    public function index(Request $request)
    {
        $query = Voter::with(['votingStation', 'consularPost', 'approvedBy']);

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('voting_station_id')) {
            $query->where('voting_station_id', $request->voting_station_id);
        }

        if ($request->filled('nationality')) {
            $query->where('nationality', $request->nationality);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        // Tri
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $voters = $query->paginate(20)->appends($request->query());

        // Statistiques pour les cartes
        $stats = [
            'total' => Voter::count(),
            'approved' => Voter::where('status', 'approved')->count(),
            'pending' => Voter::where('status', 'pending')->count(),
            'rejected' => Voter::where('status', 'rejected')->count(),
            'suspended' => Voter::where('status', 'suspended')->count(),
            'assigned' => Voter::whereNotNull('voting_station_id')->count(),
            'unassigned' => Voter::whereNull('voting_station_id')->where('status', 'approved')->count(),
        ];

        // Données pour les filtres
        $countries = Voter::distinct()->pluck('country')->filter()->sort();
        $votingStations = VotingStation::active()->orderBy('name')->get();
        $nationalities = Voter::distinct()->pluck('nationality')->filter()->sort();

        return view('content.elections.voters.index', compact(
            'voters',
            'stats',
            'countries',
            'votingStations',
            'nationalities'
        ));
    }

    /**
     * Formulaire de création d'électeur
     */
    public function create()
    {
        $countries = config('countries.list', []);
        $votingStations = VotingStation::active()->orderBy('name')->get();

        return view('content.elections.voters.create', compact('countries', 'votingStations'));
    }

    /**
     * Enregistrer un nouvel électeur
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:voters,email',
            'phone' => 'required|string|unique:voters,phone',
            'birth_date' => 'required|date|before:today',
            'birth_place' => 'nullable|string|max:255',
            'nationality' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'identity_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'proof_of_residence' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'auto_assign' => 'boolean',
            'send_notification' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Créer l'électeur
            $voterData = $request->only([
                'first_name', 'last_name', 'email', 'phone', 'birth_date',
                'birth_place', 'nationality', 'country', 'address', 'city', 'postal_code'
            ]);

            $voterData['status'] = 'pending';
            $voterData['created_by'] = auth()->id();

            // Géolocaliser l'adresse
            $fullAddress = $voterData['address'] . ', ' . $voterData['city'] . ', ' . $voterData['country'];
            $geocoding = $this->geolocationService->geocodeAddress($fullAddress);

            if ($geocoding['success']) {
                $voterData['latitude'] = $geocoding['latitude'];
                $voterData['longitude'] = $geocoding['longitude'];
            }

            $voter = Voter::create($voterData);

            // Gérer les documents
            if ($request->hasFile('identity_document')) {
                $path = $request->file('identity_document')->store('voters/documents', 'public');
                $voter->update(['identity_document_path' => $path]);
            }

            if ($request->hasFile('proof_of_residence')) {
                $path = $request->file('proof_of_residence')->store('voters/documents', 'public');
                $voter->update(['proof_of_residence_path' => $path]);
            }

            // Assignation automatique si demandée
            if ($request->boolean('auto_assign') && $voter->latitude && $voter->longitude) {
                $assignment = $this->assignmentService->assignVoterToStation($voter);
                
                if ($assignment['success']) {
                    $voter->update(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now()]);
                }
            }

            // Notification
            if ($request->boolean('send_notification')) {
                $this->ultraMsgService->notifyVoterValidation($voter, $voter->status);
            }

            DB::commit();

            return redirect()->route('voters.show', $voter)
                ->with('success', 'Électeur créé avec succès.');

        } catch (Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la création: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Afficher un électeur
     */
    public function show(Voter $voter)
    {
        $voter->load(['votingStation', 'consularPost', 'approvedBy', 'createdBy']);

        // Historique des actions
        $history = [
            [
                'action' => 'created',
                'user' => $voter->createdBy?->name ?? 'Système',
                'date' => $voter->created_at,
                'details' => 'Électeur créé',
            ],
        ];

        if ($voter->approved_at) {
            $history[] = [
                'action' => 'approved',
                'user' => $voter->approvedBy?->name ?? 'Système',
                'date' => $voter->approved_at,
                'details' => 'Électeur approuvé',
            ];
        }

        if ($voter->assigned_at) {
            $history[] = [
                'action' => 'assigned',
                'user' => 'Système',
                'date' => $voter->assigned_at,
                'details' => "Assigné au bureau: {$voter->votingStation?->name}",
            ];
        }

        // Bureaux alternatifs proches
        $alternativeStations = [];
        if ($voter->latitude && $voter->longitude) {
            $stationsInRadius = $this->geolocationService->getStationsInRadius(
                $voter->latitude,
                $voter->longitude,
                25 // 25km de rayon
            );
            
            $alternativeStations = array_slice($stationsInRadius, 0, 5);
        }

        return view('content.elections.voters.show', compact('voter', 'history', 'alternativeStations'));
    }

    /**
     * Approuver un électeur
     */
    public function approve(Request $request, Voter $voter)
    {
        if ($voter->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les électeurs en attente peuvent être approuvés.',
            ], 400);
        }

        try {
            DB::beginTransaction();

            $voter->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Assignation automatique si possible
            if ($voter->latitude && $voter->longitude) {
                $assignment = $this->assignmentService->assignVoterToStation($voter);
                
                if ($assignment['success']) {
                    // Notification d'assignation
                    $this->ultraMsgService->notifyVoterAssignment($voter->fresh());
                }
            }

            // Notification d'approbation
            $this->ultraMsgService->notifyVoterValidation($voter, 'approved');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Électeur approuvé avec succès.',
                'voter' => $voter->fresh()->load('votingStation'),
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'approbation: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Rejeter un électeur
     */
    public function reject(Request $request, Voter $voter)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        if ($voter->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les électeurs en attente peuvent être rejetés.',
            ], 400);
        }

        try {
            $voter->update([
                'status' => 'rejected',
                'rejection_reason' => $request->reason,
                'rejected_by' => auth()->id(),
                'rejected_at' => now(),
            ]);

            // Notification de rejet
            $this->ultraMsgService->notifyVoterValidation($voter, 'rejected');

            return response()->json([
                'success' => true,
                'message' => 'Électeur rejeté avec succès.',
                'voter' => $voter->fresh(),
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du rejet: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Suspendre un électeur
     */
    public function suspend(Request $request, Voter $voter)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        if (!in_array($voter->status, ['approved', 'pending'])) {
            return response()->json([
                'success' => false,
                'message' => 'Cet électeur ne peut pas être suspendu.',
            ], 400);
        }

        try {
            $voter->update([
                'status' => 'suspended',
                'suspension_reason' => $request->reason,
                'suspended_by' => auth()->id(),
                'suspended_at' => now(),
            ]);

            // Notification de suspension
            $this->ultraMsgService->notifyVoterValidation($voter, 'suspended');

            return response()->json([
                'success' => true,
                'message' => 'Électeur suspendu avec succès.',
                'voter' => $voter->fresh(),
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suspension: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Réassigner un électeur à un autre bureau
     */
    public function reassign(Request $request, Voter $voter)
    {
        $request->validate([
            'voting_station_id' => 'required|exists:voting_stations,id',
        ]);

        try {
            $newStation = VotingStation::findOrFail($request->voting_station_id);

            // Vérifier la capacité
            if ($newStation->current_capacity >= $newStation->max_capacity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le bureau sélectionné a atteint sa capacité maximale.',
                ], 400);
            }

            // Calculer la nouvelle distance
            $distance = null;
            if ($voter->latitude && $voter->longitude && $newStation->latitude && $newStation->longitude) {
                $distance = $this->geolocationService->calculateDistance(
                    $voter->latitude,
                    $voter->longitude,
                    $newStation->latitude,
                    $newStation->longitude
                );
            }

            $voter->update([
                'voting_station_id' => $newStation->id,
                'distance_to_station' => $distance,
                'assigned_at' => now(),
            ]);

            // Notification de réassignation
            $this->ultraMsgService->notifyVoterAssignment($voter->fresh());

            return response()->json([
                'success' => true,
                'message' => "Électeur réassigné au bureau {$newStation->name}.",
                'voter' => $voter->fresh()->load('votingStation'),
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réassignation: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Import CSV des électeurs
     */
    public function import()
    {
        $countries = config('countries.list', []);
        
        return view('content.elections.voters.import', compact('countries'));
    }

    /**
     * Traiter l'import CSV
     */
    public function processImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
            'country' => 'nullable|string|max:100',
            'auto_approve' => 'boolean',
            'auto_assign' => 'boolean',
            'send_notifications' => 'boolean',
        ]);

        try {
            $csvPath = $request->file('csv_file')->store('temp');
            $fullPath = Storage::path($csvPath);

            $options = [
                'country' => $request->country,
                'auto_approve' => $request->boolean('auto_approve'),
                'notify_voters' => $request->boolean('send_notifications'),
            ];

            $results = $this->assignmentService->importAndAssignVoters($fullPath, $options);

            // Nettoyer le fichier temporaire
            Storage::delete($csvPath);

            if ($results['success'] ?? true) {
                return redirect()->route('voters.index')
                    ->with('success', "Import terminé: {$results['imported']} électeurs importés, {$results['assigned']} assignés.");
            } else {
                return redirect()->back()
                    ->with('error', 'Erreur lors de l\'import: ' . $results['error'])
                    ->withInput();
            }

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'import: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Assignation automatique en masse
     */
    public function bulkAssign(Request $request)
    {
        $request->validate([
            'country' => 'nullable|string|max:100',
            'max_distance' => 'nullable|numeric|min:1|max:100',
            'notify_voters' => 'boolean',
        ]);

        try {
            $options = [
                'country' => $request->country,
                'max_distance' => $request->get('max_distance', 50),
                'notify_voters' => $request->boolean('notify_voters'),
            ];

            $results = $this->assignmentService->assignAllApprovedVoters($options);

            return response()->json([
                'success' => true,
                'message' => "Assignation terminée: {$results['assigned']} électeurs assignés sur {$results['total_processed']} traités.",
                'results' => $results,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'assignation: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export des électeurs
     */
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:csv,pdf,json,xml',
            'status' => 'nullable|string',
            'country' => 'nullable|string',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
        ]);

        try {
            $filters = $request->only(['status', 'country', 'voting_station_id', 'date_from', 'date_to']);
            $result = $this->exportService->exportVoters($filters, $request->format);

            if ($result['success']) {
                return response()->download(Storage::path($result['filepath']), $result['filename']);
            } else {
                return redirect()->back()
                    ->with('error', 'Erreur lors de l\'export: ' . $result['error']);
            }

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'export: ' . $e->getMessage());
        }
    }

    /**
     * Statistiques des électeurs
     */
    public function stats()
    {
        $assignmentStats = $this->assignmentService->getAssignmentStats();

        $statusStats = Voter::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $countryStats = Voter::select('country', DB::raw('count(*) as count'))
            ->groupBy('country')
            ->orderBy('count', 'desc')
            ->get()
            ->toArray();

        $monthlyRegistrations = Voter::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('count(*) as count')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get()
            ->toArray();

        return response()->json([
            'success' => true,
            'assignment_stats' => $assignmentStats,
            'status_stats' => $statusStats,
            'country_stats' => $countryStats,
            'monthly_registrations' => $monthlyRegistrations,
        ]);
    }

    /**
     * Recherche d'électeurs AJAX
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $voters = Voter::where(function ($q) use ($query) {
                $q->where('first_name', 'like', "%{$query}%")
                  ->orWhere('last_name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%");
            })
            ->with('votingStation')
            ->limit(10)
            ->get()
            ->map(function ($voter) {
                return [
                    'id' => $voter->id,
                    'name' => $voter->first_name . ' ' . $voter->last_name,
                    'email' => $voter->email,
                    'phone' => $voter->phone,
                    'status' => $voter->status,
                    'country' => $voter->country,
                    'voting_station' => $voter->votingStation?->name,
                ];
            });

        return response()->json($voters);
    }
}
