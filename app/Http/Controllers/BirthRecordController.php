<?php

namespace App\Http\Controllers;

use App\Models\BirthRecord;
use App\Models\User;
use App\Models\ConsularPost;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BirthRecordController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_birth_records')->only(['index', 'show', 'dashboard', 'verify']);
        $this->middleware('permission:create_birth_records')->only(['create', 'store']);
        $this->middleware('permission:edit_birth_records')->only(['edit', 'update']);
        $this->middleware('permission:delete_birth_records')->only(['destroy']);
        $this->middleware('permission:validate_birth_records')->only(['validate', 'reject']);
        $this->middleware('permission:manage_birth_records')->only(['dashboard', 'statistics', 'export']);
    }

    /**
     * Display a listing of birth records with advanced filtering
     */
    public function index(Request $request)
    {
        $query = BirthRecord::with(['ajoutePar', 'validePar', 'consularPost']);

        // Filtres avancés
        if ($request->filled('year')) {
            $query->byYear($request->year);
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('center')) {
            $query->byCenter($request->center);
        }

        if ($request->filled('commune')) {
            $query->byCommune($request->commune);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Tri dynamique
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $birthRecords = $query->paginate(15);

        // Données pour les filtres
        $years = BirthRecord::selectRaw('DISTINCT annee_registre')
                           ->orderBy('annee_registre', 'desc')
                           ->pluck('annee_registre');

        $centers = BirthRecord::selectRaw('DISTINCT centre')
                             ->whereNotNull('centre')
                             ->orderBy('centre')
                             ->pluck('centre');

        $communes = BirthRecord::selectRaw('DISTINCT commune')
                              ->whereNotNull('commune')
                              ->orderBy('commune')
                              ->pluck('commune');

        // Réponse AJAX pour DataTables
        if ($request->ajax()) {
            return response()->json([
                'html' => view('content.birth-records.partials.table', compact('birthRecords'))->render(),
                'pagination' => $birthRecords->links()->render()
            ]);
        }

        return view('content.birth-records.index', compact('birthRecords', 'years', 'centers', 'communes'));
    }

    /**
     * Show the form for creating a new birth record
     */
    public function create()
    {
        $consularPosts = ConsularPost::active()->get();
        $currentYear = date('Y');
        $nextNumber = BirthRecord::getNextRegistreNumber($currentYear);

        return view('content.birth-records.create', compact('consularPosts', 'currentYear', 'nextNumber'));
    }

    /**
     * Store a newly created birth record with comprehensive validation
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'annee_registre' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'numero_registre' => 'required|integer|min:1',
            'numero_registre_lettres' => 'nullable|string|max:255',
            'date_naissance' => 'required|date|before_or_equal:today',
            'heure_naissance' => 'nullable|date_format:H:i',
            'lieu_naissance' => 'required|string|max:255',
            'sexe' => 'required|in:masculin,feminin',
            'prenom_enfant' => 'required|string|max:255',
            'nom_enfant' => 'required|string|max:255',
            'prenom_pere' => 'nullable|string|max:255',
            'nom_pere' => 'nullable|string|max:255',
            'prenom_mere' => 'required|string|max:255',
            'nom_mere' => 'required|string|max:255',
            'centre' => 'nullable|string|max:255',
            'commune' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'extrait_date' => 'nullable|date',
            'extrait_lieu' => 'nullable|string|max:255',
            'officier_etat_civil' => 'nullable|string|max:255',
            'scan_original_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'consular_post_id' => 'nullable|exists:consular_posts,id'
        ]);

        // Validation métier : unicité du numéro de registre
        $validator->after(function ($validator) use ($request) {
            if (BirthRecord::existsRegistreNumber($request->annee_registre, $request->numero_registre)) {
                $validator->errors()->add('numero_registre', 'Ce numéro de registre existe déjà pour cette année.');
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['ajoute_par'] = Auth::id();

            // Gestion upload sécurisé du scan PDF
            if ($request->hasFile('scan_original_pdf')) {
                $file = $request->file('scan_original_pdf');
                $filename = 'birth_records/' . Str::uuid() . '.pdf';
                $data['scan_original_pdf'] = $file->storeAs('public', $filename);
            }

            $birthRecord = BirthRecord::create($data);

            // Génération automatique du QR code
            $birthRecord->generateQrCode();

            DB::commit();

            return redirect()->route('birth-records.show', $birthRecord)
                           ->with('success', 'Acte de naissance enregistré avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de l\'enregistrement: ' . $e->getMessage()])
                        ->withInput();
        }
    }

    /**
     * Display the specified birth record
     */
    public function show(BirthRecord $birthRecord)
    {
        $birthRecord->load(['ajoutePar', 'validePar', 'consularPost']);
        return view('content.birth-records.show', compact('birthRecord'));
    }

    /**
     * Show the form for editing the specified birth record
     */
    public function edit(BirthRecord $birthRecord)
    {
        // Règle métier : seuls les actes en attente peuvent être modifiés
        if (!$birthRecord->can_be_edited) {
            return redirect()->route('birth-records.show', $birthRecord)
                           ->with('error', 'Cet acte ne peut plus être modifié car il a été validé.');
        }

        $consularPosts = ConsularPost::active()->get();
        return view('content.birth-records.edit', compact('birthRecord', 'consularPosts'));
    }

    /**
     * Update the specified birth record (numéro de registre protégé)
     */
    public function update(Request $request, BirthRecord $birthRecord)
    {
        if (!$birthRecord->can_be_edited) {
            return redirect()->route('birth-records.show', $birthRecord)
                           ->with('error', 'Cet acte ne peut plus être modifié.');
        }

        $validator = Validator::make($request->all(), [
            'numero_registre_lettres' => 'nullable|string|max:255',
            'date_naissance' => 'required|date|before_or_equal:today',
            'heure_naissance' => 'nullable|date_format:H:i',
            'lieu_naissance' => 'required|string|max:255',
            'sexe' => 'required|in:masculin,feminin',
            'prenom_enfant' => 'required|string|max:255',
            'nom_enfant' => 'required|string|max:255',
            'prenom_pere' => 'nullable|string|max:255',
            'nom_pere' => 'nullable|string|max:255',
            'prenom_mere' => 'required|string|max:255',
            'nom_mere' => 'required|string|max:255',
            'centre' => 'nullable|string|max:255',
            'commune' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'extrait_date' => 'nullable|date',
            'extrait_lieu' => 'nullable|string|max:255',
            'officier_etat_civil' => 'nullable|string|max:255',
            'scan_original_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'consular_post_id' => 'nullable|exists:consular_posts,id'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Exclure les champs protégés (numéro de registre)
            $data = $request->except(['annee_registre', 'numero_registre']);

            // Gestion du nouveau scan PDF
            if ($request->hasFile('scan_original_pdf')) {
                // Supprimer l'ancien fichier
                if ($birthRecord->scan_original_pdf) {
                    Storage::delete('public/' . $birthRecord->scan_original_pdf);
                }

                $file = $request->file('scan_original_pdf');
                $filename = 'birth_records/' . Str::uuid() . '.pdf';
                $data['scan_original_pdf'] = $file->storeAs('public', $filename);
            }

            $birthRecord->update($data);

            return redirect()->route('birth-records.show', $birthRecord)
                           ->with('success', 'Acte de naissance mis à jour avec succès.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()])
                        ->withInput();
        }
    }

    /**
     * Remove the specified birth record (seulement si non validé)
     */
    public function destroy(BirthRecord $birthRecord)
    {
        if ($birthRecord->is_validated) {
            return response()->json(['error' => 'Impossible de supprimer un acte validé.'], 403);
        }

        try {
            // Supprimer le fichier scan associé
            if ($birthRecord->scan_original_pdf) {
                Storage::delete('public/' . $birthRecord->scan_original_pdf);
            }

            $birthRecord->delete();

            return response()->json(['success' => 'Acte supprimé avec succès.']);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de la suppression.'], 500);
        }
    }

    /**
     * Validate a birth record (workflow validation)
     */
    public function validateRecord(Request $request, BirthRecord $birthRecord): JsonResponse
    {
        if (!Auth::user()->can('validate_birth_records')) {
            return response()->json(['error' => 'Permission refusée.'], 403);
        }

        if ($birthRecord->validate(Auth::user())) {
            return response()->json(['success' => 'Acte validé avec succès.']);
        }

        return response()->json(['error' => 'Impossible de valider cet acte.'], 400);
    }

    /**
     * Reject a birth record (workflow validation)
     */
    public function reject(Request $request, BirthRecord $birthRecord): JsonResponse
    {
        if (!Auth::user()->can('validate_birth_records')) {
            return response()->json(['error' => 'Permission refusée.'], 403);
        }

        if ($birthRecord->reject(Auth::user())) {
            return response()->json(['success' => 'Acte rejeté avec succès.']);
        }

        return response()->json(['error' => 'Impossible de rejeter cet acte.'], 400);
    }

    /**
     * Verify birth record via QR code (public access)
     */
    public function verify(Request $request, int $year, int $number)
    {
        $birthRecord = BirthRecord::where('annee_registre', $year)
                                 ->where('numero_registre', $number)
                                 ->first();

        if (!$birthRecord) {
            return view('content.birth-records.verify-error', [
                'message' => 'Acte de naissance non trouvé.',
                'reference' => $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT)
            ]);
        }

        if (!$birthRecord->is_validated) {
            return view('content.birth-records.verify-error', [
                'message' => 'Cet acte n\'est pas encore validé.',
                'reference' => $birthRecord->registre_reference
            ]);
        }

        return view('content.birth-records.verify', compact('birthRecord'));
    }

    /**
     * Generate official PDF of birth record
     */
    public function generatePdf(BirthRecord $birthRecord)
    {
        if (!$birthRecord->is_validated) {
            return back()->with('error', 'Seuls les actes validés peuvent être imprimés.');
        }

        $qrCode = base64_encode(QrCode::format('png')->size(100)->generate($birthRecord->qr_code_verification_url));

        $pdf = Pdf::loadView('content.birth-records.pdf', compact('birthRecord', 'qrCode'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('acte_naissance_' . $birthRecord->registre_reference . '.pdf');
    }

    /**
     * Dashboard with comprehensive statistics
     */
    public function dashboard(Request $request)
    {
        $currentYear = $request->get('year', date('Y'));

        $stats = BirthRecord::getStatisticsByYear($currentYear);
        $centerStats = BirthRecord::getStatisticsByCenter();
        $recentRecords = BirthRecord::getRecentRecords(10);

        // Données pour graphiques mensuels
        $monthlyStats = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyStats[] = BirthRecord::whereYear('date_naissance', $currentYear)
                                        ->whereMonth('date_naissance', $month)
                                        ->count();
        }

        return view('content.birth-records.dashboard', compact(
            'stats', 'centerStats', 'recentRecords', 'monthlyStats', 'currentYear'
        ));
    }

    /**
     * Import OCR data from PDF scan
     */
    public function importOcr(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pdf_file' => 'required|file|mimes:pdf|max:10240',
            'birth_record_id' => 'nullable|exists:birth_records,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $ocrData = $this->processOcr($request->file('pdf_file'));

            if ($request->filled('birth_record_id')) {
                $birthRecord = BirthRecord::find($request->birth_record_id);
                $birthRecord->updateOcrData($ocrData['data'], $ocrData['confidence']);
            }

            return response()->json([
                'success' => true,
                'data' => $ocrData['data'],
                'confidence' => $ocrData['confidence']
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur OCR: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Process OCR simulation
     */
    private function processOcr($file): array
    {
        return [
            'data' => [
                'prenom_enfant' => 'Amadou',
                'nom_enfant' => 'FALL',
                'date_naissance' => '2020-03-15',
                'lieu_naissance' => 'Dakar',
                'sexe' => 'masculin',
                'prenom_pere' => 'Ibrahim',
                'nom_pere' => 'FALL',
                'prenom_mere' => 'Fatou',
                'nom_mere' => 'DIOP'
            ],
            'confidence' => 85.5
        ];
    }

    /**
     * Export birth records to CSV
     */
    public function export(Request $request)
    {
        $query = BirthRecord::with(['ajoutePar', 'validePar', 'consularPost']);

        if ($request->filled('year')) {
            $query->byYear($request->year);
        }

        $birthRecords = $query->get();
        $filename = 'actes_naissance_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($birthRecords) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, [
                'Référence', 'Prénom', 'Nom', 'Date naissance', 'Lieu naissance',
                'Sexe', 'Père', 'Mère', 'Centre', 'Statut', 'Créé le'
            ]);

            foreach ($birthRecords as $record) {
                fputcsv($file, [
                    $record->registre_reference,
                    $record->prenom_enfant,
                    $record->nom_enfant,
                    $record->date_naissance->format('d/m/Y'),
                    $record->lieu_naissance,
                    ucfirst($record->sexe),
                    trim($record->prenom_pere . ' ' . $record->nom_pere),
                    trim($record->prenom_mere . ' ' . $record->nom_mere),
                    $record->centre,
                    $record->status_display,
                    $record->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
