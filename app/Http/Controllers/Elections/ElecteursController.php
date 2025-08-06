<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\Electeur;
use App\Models\Elections\ElectionScrutin;
use App\Models\Elections\BureauVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ElecteursController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:elections.electeurs.view']);
    }

    /**
     * Liste des électeurs
     */
    public function index(Request $request)
    {
        $query = Electeur::with(['scrutin', 'bureau', 'inscripteur', 'validateur'])
                         ->when($request->scrutin_id, function($q, $scrutinId) {
                             return $q->where('scrutin_id', $scrutinId);
                         })
                         ->when($request->bureau_id, function($q, $bureauId) {
                             return $q->where('bureau_id', $bureauId);
                         })
                         ->when($request->status, function($q, $status) {
                             return $q->where('status', $status);
                         })
                         ->when($request->pays, function($q, $pays) {
                             return $q->where('pays_residence', $pays);
                         })
                         ->when($request->search, function($q, $search) {
                             return $q->where(function($query) use ($search) {
                                 $query->where('nom', 'like', "%{$search}%")
                                       ->orWhere('prenom', 'like', "%{$search}%")
                                       ->orWhere('numero_electeur', 'like', "%{$search}%")
                                       ->orWhere('telephone', 'like', "%{$search}%");
                             });
                         });

        $electeurs = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();
        
        $stats = [
            'total_electeurs' => Electeur::count(),
            'electeurs_valides' => Electeur::valides()->count(),
            'electeurs_en_attente' => Electeur::enAttente()->count(),
            'electeurs_refuses' => Electeur::where('status', Electeur::STATUS_REFUSE)->count(),
            'ayant_vote' => Electeur::ayantVote()->count(),
            'par_pays' => Electeur::selectRaw('pays_residence, COUNT(*) as count')
                                 ->groupBy('pays_residence')
                                 ->pluck('count', 'pays_residence')
        ];

        return view('content.elections.electeurs.index', compact('electeurs', 'scrutins', 'bureaux', 'stats'));
    }

    /**
     * Formulaire d'inscription d'un électeur
     */
    public function create(Request $request)
    {
        $this->authorize('elections.electeurs.create');
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();
        $scrutinId = $request->get('scrutin_id');
        
        $scrutin = $scrutinId ? ElectionScrutin::findOrFail($scrutinId) : null;

        return view('content.elections.electeurs.create', compact('scrutins', 'bureaux', 'scrutin'));
    }

    /**
     * Enregistrement d'un nouvel électeur
     */
    public function store(Request $request)
    {
        $this->authorize('elections.electeurs.create');

        $request->validate([
            'scrutin_id' => 'required|exists:election_scrutins,id',
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'lieu_naissance' => 'required|string|max:255',
            'nationalite' => 'required|string|max:100',
            'sexe' => 'required|in:M,F',
            'adresse' => 'required|string|max:500',
            'ville' => 'required|string|max:255',
            'pays_residence' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'numero_cni' => 'nullable|string|max:50',
            'numero_passeport' => 'nullable|string|max:50',
            'numero_carte_consulaire' => 'nullable|string|max:50',
            'documents_fournis' => 'nullable|array',
            'documents_fournis.*' => 'file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        try {
            DB::beginTransaction();

            // Vérifier l'âge minimum (18 ans)
            $age = now()->diffInYears($request->date_naissance);
            if ($age < 18) {
                return back()->withErrors(['date_naissance' => 'L\'électeur doit avoir au moins 18 ans.']);
            }

            // Vérifier l'unicité (même personne ne peut s'inscrire deux fois)
            $existant = Electeur::where('scrutin_id', $request->scrutin_id)
                               ->where(function($query) use ($request) {
                                   $query->where('numero_cni', $request->numero_cni)
                                         ->orWhere('numero_passeport', $request->numero_passeport)
                                         ->orWhere('telephone', $request->telephone);
                               })
                               ->exists();

            if ($existant) {
                return back()->withErrors(['general' => 'Cette personne est déjà inscrite pour ce scrutin.']);
            }

            $data = $request->except(['documents_fournis']);
            $data['inscrit_par'] = auth()->id();
            $data['status'] = Electeur::STATUS_EN_ATTENTE;
            $data['date_inscription'] = now();
            $data['is_active'] = true;

            // Upload des documents
            $documentsFournis = [];
            if ($request->hasFile('documents_fournis')) {
                foreach ($request->file('documents_fournis') as $key => $file) {
                    $path = $file->store('elections/electeurs/documents', 'public');
                    $documentsFournis[$key] = [
                        'nom' => $file->getClientOriginalName(),
                        'path' => $path,
                        'type' => $file->getClientMimeType(),
                        'taille' => $file->getSize(),
                        'uploaded_at' => now()
                    ];
                }
            }
            $data['documents_fournis'] = $documentsFournis;

            $electeur = Electeur::create($data);

            // Notification UltraMsg de confirmation d'inscription
            if ($electeur->telephone) {
                app('ultramsg')->sendMessage(
                    $electeur->telephone,
                    "📝 INSCRIPTION ÉLECTORALE\n\n" .
                    "Bonjour {$electeur->prenom},\n\n" .
                    "Votre demande d'inscription électorale a été enregistrée.\n\n" .
                    "🗳️ Scrutin: {$electeur->scrutin->title}\n" .
                    "📅 Date: {$electeur->scrutin->election_date->format('d/m/Y')}\n\n" .
                    "Votre dossier est en cours de validation.\n" .
                    "Vous recevrez une notification dès validation."
                );
            }

            // Log d'activité
            activity()
                ->performedOn($electeur)
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'electeur_registered',
                    'scrutin' => $electeur->scrutin->title
                ])
                ->log('Nouvel électeur inscrit');

            DB::commit();

            return redirect()->route('elections.electeurs.show', $electeur)
                           ->with('success', 'Électeur inscrit avec succès. En attente de validation.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                        ->with('error', 'Erreur lors de l\'inscription: ' . $e->getMessage());
        }
    }

    /**
     * Affichage d'un électeur
     */
    public function show(Electeur $electeur)
    {
        $electeur->load(['scrutin', 'bureau', 'inscripteur', 'validateur', 'votes']);
        
        return view('content.elections.electeurs.show', compact('electeur'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Electeur $electeur)
    {
        $this->authorize('elections.electeurs.edit');
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();
        
        return view('content.elections.electeurs.edit', compact('electeur', 'scrutins', 'bureaux'));
    }

    /**
     * Mise à jour d'un électeur
     */
    public function update(Request $request, Electeur $electeur)
    {
        $this->authorize('elections.electeurs.edit');

        $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'lieu_naissance' => 'required|string|max:255',
            'nationalite' => 'required|string|max:100',
            'sexe' => 'required|in:M,F',
            'adresse' => 'required|string|max:500',
            'ville' => 'required|string|max:255',
            'pays_residence' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'numero_cni' => 'nullable|string|max:50',
            'numero_passeport' => 'nullable|string|max:50',
            'numero_carte_consulaire' => 'nullable|string|max:50'
        ]);

        try {
            $electeur->update($request->all());

            // Log d'activité
            activity()
                ->performedOn($electeur)
                ->causedBy(auth()->user())
                ->withProperties(['action' => 'electeur_updated'])
                ->log('Électeur mis à jour');

            return redirect()->route('elections.electeurs.show', $electeur)
                           ->with('success', 'Électeur mis à jour avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                        ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Validation d'un électeur
     */
    public function valider(Request $request, Electeur $electeur)
    {
        $this->authorize('elections.electeurs.validate');

        $request->validate([
            'bureau_id' => 'nullable|exists:bureaux_vote,id'
        ]);

        try {
            $electeur->valider(auth()->user(), $request->bureau_id);

            return response()->json([
                'success' => true,
                'message' => 'Électeur validé avec succès.',
                'electeur' => [
                    'numero_electeur' => $electeur->numero_electeur,
                    'bureau' => $electeur->bureau->nom ?? 'Auto-assigné'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Refus d'un électeur
     */
    public function refuser(Request $request, Electeur $electeur)
    {
        $this->authorize('elections.electeurs.validate');

        $request->validate([
            'motif' => 'required|string|max:1000'
        ]);

        try {
            $electeur->refuser($request->motif, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Électeur refusé avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Changement de bureau d'un électeur
     */
    public function changerBureau(Request $request, Electeur $electeur)
    {
        $this->authorize('elections.electeurs.manage');

        $request->validate([
            'nouveau_bureau_id' => 'required|exists:bureaux_vote,id'
        ]);

        try {
            $electeur->changerBureau($request->nouveau_bureau_id, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Bureau changé avec succès.',
                'nouveau_bureau' => $electeur->bureau->nom
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import d'électeurs depuis CSV
     */
    public function import(Request $request)
    {
        $this->authorize('elections.electeurs.import');

        $request->validate([
            'scrutin_id' => 'required|exists:election_scrutins,id',
            'fichier_csv' => 'required|file|mimes:csv,txt|max:10240'
        ]);

        try {
            $csvData = array_map('str_getcsv', file($request->file('fichier_csv')->path()));
            $headers = array_shift($csvData); // Première ligne = en-têtes

            // Mapper les données CSV
            $electeursData = [];
            foreach ($csvData as $row) {
                $electeursData[] = array_combine($headers, $row);
            }

            $resultat = Electeur::importFromCsv($electeursData, $request->scrutin_id, auth()->user());

            return response()->json([
                'success' => true,
                'message' => "{$resultat['imported']} électeur(s) importé(s) avec succès.",
                'imported' => $resultat['imported'],
                'errors' => $resultat['errors']
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export des électeurs
     */
    public function export(Request $request)
    {
        $this->authorize('elections.electeurs.export');

        $format = $request->get('format', 'excel');
        $scrutinId = $request->get('scrutin_id');
        $status = $request->get('status');

        $query = Electeur::with(['scrutin', 'bureau']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }
        
        if ($status) {
            $query->where('status', $status);
        }

        $electeurs = $query->get();

        $filename = 'electeurs_' . now()->format('Y-m-d_H-i-s');

        switch ($format) {
            case 'pdf':
                return $this->exportPDF($electeurs, $filename);
            case 'csv':
                return $this->exportCSV($electeurs, $filename);
            default:
                return $this->exportExcel($electeurs, $filename);
        }
    }

    /**
     * Dashboard des électeurs
     */
    public function dashboard(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = Electeur::with(['scrutin', 'bureau']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        // KPIs
        $stats = [
            'total_electeurs' => $query->clone()->count(),
            'electeurs_valides' => $query->clone()->valides()->count(),
            'electeurs_en_attente' => $query->clone()->enAttente()->count(),
            'ayant_vote' => $query->clone()->ayantVote()->count(),
            'taux_participation' => 0
        ];

        if ($stats['electeurs_valides'] > 0) {
            $stats['taux_participation'] = round(($stats['ayant_vote'] / $stats['electeurs_valides']) * 100, 2);
        }

        // Données pour graphiques
        $graphiques = [
            'evolution_inscriptions' => $this->getEvolutionInscriptions($scrutinId),
            'repartition_par_pays' => $this->getRepartitionParPays($scrutinId),
            'repartition_par_age' => $this->getRepartitionParAge($scrutinId),
            'repartition_par_sexe' => $this->getRepartitionParSexe($scrutinId),
            'statuts_validation' => $this->getStatutsValidation($scrutinId)
        ];

        // Électeurs récents
        $electeurs_recents = $query->clone()->latest()->limit(10)->get();

        $scrutins = ElectionScrutin::active()->get();

        return view('content.elections.electeurs.dashboard', compact(
            'stats', 
            'graphiques', 
            'electeurs_recents', 
            'scrutins'
        ));
    }

    /**
     * Validation en lot
     */
    public function validerEnLot(Request $request)
    {
        $this->authorize('elections.electeurs.validate');

        $request->validate([
            'electeur_ids' => 'required|array',
            'electeur_ids.*' => 'exists:electeurs,id',
            'bureau_id' => 'nullable|exists:bureaux_vote,id'
        ]);

        try {
            DB::beginTransaction();

            $valides = 0;
            $erreurs = [];

            foreach ($request->electeur_ids as $electeurId) {
                try {
                    $electeur = Electeur::findOrFail($electeurId);
                    $electeur->valider(auth()->user(), $request->bureau_id);
                    $valides++;
                } catch (\Exception $e) {
                    $erreurs[] = "Électeur ID {$electeurId}: " . $e->getMessage();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "{$valides} électeur(s) validé(s) avec succès.",
                'valides' => $valides,
                'erreurs' => $erreurs
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la validation en lot: ' . $e->getMessage()
            ], 500);
        }
    }

    // Méthodes privées pour les données graphiques
    private function getEvolutionInscriptions($scrutinId)
    {
        $query = Electeur::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                        ->where('created_at', '>=', now()->subDays(30))
                        ->groupBy('date')
                        ->orderBy('date');

        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->get()->pluck('count', 'date');
    }

    private function getRepartitionParPays($scrutinId)
    {
        $query = Electeur::selectRaw('pays_residence, COUNT(*) as count')
                        ->groupBy('pays_residence');

        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->get()->pluck('count', 'pays_residence');
    }

    private function getRepartitionParAge($scrutinId)
    {
        $query = Electeur::selectRaw('
            CASE 
                WHEN TIMESTAMPDIFF(YEAR, date_naissance, CURDATE()) BETWEEN 18 AND 25 THEN "18-25"
                WHEN TIMESTAMPDIFF(YEAR, date_naissance, CURDATE()) BETWEEN 26 AND 35 THEN "26-35"
                WHEN TIMESTAMPDIFF(YEAR, date_naissance, CURDATE()) BETWEEN 36 AND 50 THEN "36-50"
                WHEN TIMESTAMPDIFF(YEAR, date_naissance, CURDATE()) BETWEEN 51 AND 65 THEN "51-65"
                ELSE "65+"
            END as tranche_age,
            COUNT(*) as count
        ')->groupBy('tranche_age');

        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->get()->pluck('count', 'tranche_age');
    }

    private function getRepartitionParSexe($scrutinId)
    {
        $query = Electeur::selectRaw('sexe, COUNT(*) as count')
                        ->groupBy('sexe');

        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->get()->pluck('count', 'sexe');
    }

    private function getStatutsValidation($scrutinId)
    {
        $query = Electeur::selectRaw('status, COUNT(*) as count')
                        ->groupBy('status');

        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->get()->pluck('count', 'status');
    }

    // Méthodes d'export
    private function exportPDF($electeurs, $filename)
    {
        // Implémentation export PDF
        // return PDF::loadView('elections.electeurs.export-pdf', compact('electeurs'))->download($filename . '.pdf');
    }

    private function exportCSV($electeurs, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        $callback = function() use ($electeurs) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, [
                'Numéro Électeur', 'Nom Complet', 'Date Naissance', 'Nationalité', 
                'Sexe', 'Adresse', 'Téléphone', 'Email', 'Bureau', 'Statut', 
                'Date Inscription', 'A Voté'
            ]);

            // Données
            foreach ($electeurs as $electeur) {
                fputcsv($file, $electeur->getDataForExport());
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel($electeurs, $filename)
    {
        // Implémentation export Excel avec Maatwebsite/Excel
        // return Excel::download(new ElecteursExport($electeurs), $filename . '.xlsx');
    }
}
