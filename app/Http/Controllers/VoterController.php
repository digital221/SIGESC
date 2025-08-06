<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use App\Models\VotingStation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class VoterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_voters')->only(['index', 'show', 'byStatus', 'byStation']);
        $this->middleware('permission:create_voters')->only(['create', 'store']);
        $this->middleware('permission:edit_voters')->only(['edit', 'update']);
        $this->middleware('permission:delete_voters')->only(['destroy']);
        $this->middleware('permission:manage_voters')->only(['approve', 'reject', 'suspend', 'activate']);
        $this->middleware('permission:export_voters')->only(['exportExcel', 'exportPdf']);
    }

    /**
     * Display a listing of voters
     */
    public function index(Request $request)
    {
        $query = Voter::with(['votingStation', 'consularCard']);

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('voter_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('voting_station_id')) {
            $query->where('voting_station_id', $request->voting_station_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $voters = $query->orderBy('created_at', 'desc')->paginate(20);

        // Statistiques pour les KPIs
        $stats = [
            'total' => Voter::count(),
            'active' => Voter::where('status', 'active')->count(),
            'pending' => Voter::where('status', 'pending')->count(),
            'suspended' => Voter::where('status', 'suspended')->count(),
            'rejected' => Voter::where('status', 'rejected')->count(),
        ];

        $votingStations = VotingStation::orderBy('name')->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('content.elections.voters.partials.table', compact('voters'))->render(),
                'pagination' => $voters->appends($request->all())->links()->render(),
                'stats' => $stats
            ]);
        }

        return view('content.elections.voters.index', compact('voters', 'stats', 'votingStations'));
    }

    /**
     * Show the form for creating a new voter
     */
    public function create()
    {
        $votingStations = VotingStation::where('status', 'active')->orderBy('name')->get();
        
        return view('content.elections.voters.create', compact('votingStations'));
    }

    /**
     * Store a newly created voter
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:voters,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'place_of_birth' => 'required|string|max:255',
            'nationality' => 'required|string|max:100',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'consular_card_id' => 'nullable|exists:consular_cards,id',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
            'identity_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'proof_of_residence' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'notes' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            // Générer un ID électeur unique
            $validated['voter_id'] = $this->generateVoterId();
            $validated['status'] = 'pending';
            $validated['registered_by'] = Auth::id();

            // Upload des documents
            if ($request->hasFile('identity_document')) {
                $validated['identity_document_path'] = $request->file('identity_document')
                    ->store('voters/identity', 'public');
            }

            if ($request->hasFile('proof_of_residence')) {
                $validated['proof_of_residence_path'] = $request->file('proof_of_residence')
                    ->store('voters/residence', 'public');
            }

            $voter = Voter::create($validated);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Électeur enregistré avec succès',
                    'voter' => $voter->load(['votingStation', 'consularCard'])
                ]);
            }

            return redirect()->route('elections.voters.show', $voter)
                ->with('success', 'Électeur enregistré avec succès');

        } catch (\Exception $e) {
            DB::rollback();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'enregistrement: ' . $e->getMessage()
                ], 422);
            }

            return back()->withInput()
                ->with('error', 'Erreur lors de l\'enregistrement: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified voter
     */
    public function show(Voter $voter)
    {
        $voter->load(['votingStation', 'consularCard', 'registeredBy']);
        
        return view('content.elections.voters.show', compact('voter'));
    }

    /**
     * Show the form for editing the specified voter
     */
    public function edit(Voter $voter)
    {
        $votingStations = VotingStation::where('status', 'active')->orderBy('name')->get();
        
        return view('content.elections.voters.edit', compact('voter', 'votingStations'));
    }

    /**
     * Update the specified voter
     */
    public function update(Request $request, Voter $voter)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:voters,email,' . $voter->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'place_of_birth' => 'required|string|max:255',
            'nationality' => 'required|string|max:100',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'consular_card_id' => 'nullable|exists:consular_cards,id',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
            'identity_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'proof_of_residence' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'notes' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            // Upload des nouveaux documents si fournis
            if ($request->hasFile('identity_document')) {
                // Supprimer l'ancien fichier
                if ($voter->identity_document_path) {
                    Storage::disk('public')->delete($voter->identity_document_path);
                }
                $validated['identity_document_path'] = $request->file('identity_document')
                    ->store('voters/identity', 'public');
            }

            if ($request->hasFile('proof_of_residence')) {
                // Supprimer l'ancien fichier
                if ($voter->proof_of_residence_path) {
                    Storage::disk('public')->delete($voter->proof_of_residence_path);
                }
                $validated['proof_of_residence_path'] = $request->file('proof_of_residence')
                    ->store('voters/residence', 'public');
            }

            $voter->update($validated);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Électeur mis à jour avec succès',
                    'voter' => $voter->fresh()->load(['votingStation', 'consularCard'])
                ]);
            }

            return redirect()->route('elections.voters.show', $voter)
                ->with('success', 'Électeur mis à jour avec succès');

        } catch (\Exception $e) {
            DB::rollback();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
                ], 422);
            }

            return back()->withInput()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified voter
     */
    public function destroy(Voter $voter)
    {
        try {
            // Supprimer les fichiers associés
            if ($voter->identity_document_path) {
                Storage::disk('public')->delete($voter->identity_document_path);
            }
            if ($voter->proof_of_residence_path) {
                Storage::disk('public')->delete($voter->proof_of_residence_path);
            }

            $voter->delete();

            return response()->json([
                'success' => true,
                'message' => 'Électeur supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Approve a voter
     */
    public function approve(Request $request, Voter $voter)
    {
        try {
            $voter->update([
                'status' => 'active',
                'approved_at' => now(),
                'approved_by' => Auth::id(),
                'notes' => $request->notes
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Électeur approuvé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'approbation: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Reject a voter
     */
    public function reject(Request $request, Voter $voter)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        try {
            $voter->update([
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejected_by' => Auth::id(),
                'rejection_reason' => $request->rejection_reason,
                'notes' => $request->notes
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Électeur rejeté avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du rejet: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Suspend a voter
     */
    public function suspend(Request $request, Voter $voter)
    {
        $request->validate([
            'suspension_reason' => 'required|string|max:500'
        ]);

        try {
            $voter->update([
                'status' => 'suspended',
                'suspended_at' => now(),
                'suspended_by' => Auth::id(),
                'suspension_reason' => $request->suspension_reason,
                'notes' => $request->notes
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Électeur suspendu avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suspension: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Activate a voter
     */
    public function activate(Request $request, Voter $voter)
    {
        try {
            $voter->update([
                'status' => 'active',
                'activated_at' => now(),
                'activated_by' => Auth::id(),
                'notes' => $request->notes
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Électeur activé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'activation: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Filter voters by status
     */
    public function byStatus(Request $request, $status)
    {
        $query = Voter::with(['votingStation', 'consularCard'])
            ->where('status', $status);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('voter_id', 'like', "%{$search}%");
            });
        }

        $voters = $query->orderBy('created_at', 'desc')->paginate(20);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('content.elections.voters.partials.table', compact('voters'))->render(),
                'pagination' => $voters->appends($request->all())->links()->render()
            ]);
        }

        return view('content.elections.voters.by-status', compact('voters', 'status'));
    }

    /**
     * Filter voters by voting station
     */
    public function byStation(Request $request, $station)
    {
        $votingStation = VotingStation::findOrFail($station);
        
        $query = Voter::with(['votingStation', 'consularCard'])
            ->where('voting_station_id', $station);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('voter_id', 'like', "%{$search}%");
            });
        }

        $voters = $query->orderBy('created_at', 'desc')->paginate(20);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('content.elections.voters.partials.table', compact('voters'))->render(),
                'pagination' => $voters->appends($request->all())->links()->render()
            ]);
        }

        return view('content.elections.voters.by-station', compact('voters', 'votingStation'));
    }

    /**
     * Export voters to Excel
     */
    public function exportExcel(Request $request)
    {
        $query = Voter::with(['votingStation', 'consularCard']);

        // Appliquer les mêmes filtres que l'index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('voting_station_id')) {
            $query->where('voting_station_id', $request->voting_station_id);
        }

        $voters = $query->orderBy('created_at', 'desc')->get();

        return Excel::download(new VotersExport($voters), 'electeurs_' . date('Y-m-d_H-i-s') . '.xlsx');
    }

    /**
     * Export voters to PDF
     */
    public function exportPdf(Request $request)
    {
        $query = Voter::with(['votingStation', 'consularCard']);

        // Appliquer les mêmes filtres que l'index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('voting_station_id')) {
            $query->where('voting_station_id', $request->voting_station_id);
        }

        $voters = $query->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('content.elections.voters.exports.pdf', compact('voters'));
        
        return $pdf->download('electeurs_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Generate unique voter ID
     */
    private function generateVoterId()
    {
        $year = date('Y');
        $prefix = 'ELE';
        
        do {
            $number = str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
            $voterId = $prefix . '-' . $year . '-' . $number;
        } while (Voter::where('voter_id', $voterId)->exists());

        return $voterId;
    }
}
